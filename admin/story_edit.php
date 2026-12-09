<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$e = [Security::class, 'e'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$story = $id ? StoriesRepo::findById($id) : null;
if ($id && !$story) {
    header('Location: ' . app_url('admin/stories.php'));
    exit;
}

$presetCategories = [
    'Zanzibar Travel Guide • Coast',
    'Wildlife Tracking • Serengeti',
    'Seasonal Planning • Serengeti',
    'Conservation & TAWA • Walking',
    'Living Heritage • Culture',
    'Field Craft • Photography',
    'Kilimanjaro • Trekking Tips',
    'Trip Planning & Packing',
];

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Security token expired. Please reload and resubmit.';
    } else {
        $title     = trim((string)($_POST['title'] ?? ''));
        $rawKw     = trim((string)($_POST['primary_keyword'] ?? ''));
        $slugRaw   = trim((string)($_POST['slug'] ?? ''));
        $catPreset = trim((string)($_POST['category_preset'] ?? ''));
        $catCustom = trim((string)($_POST['category'] ?? ''));
        $category  = ($catPreset !== '' && $catPreset !== '__custom__')
            ? $catPreset
            : ($catCustom !== '' ? $catCustom : 'Zanzibar Travel Guide • Coast');

        $h1Input   = trim((string)($_POST['h1'] ?? ''));
        $metaTitleIn = trim((string)($_POST['meta_title'] ?? ''));
        $metaDescIn  = trim((string)($_POST['meta_description'] ?? ''));
        $aeoAnswer   = trim((string)($_POST['aeo_answer'] ?? ''));
        $readTimeIn  = trim((string)($_POST['read_time'] ?? ''));
        $excerptIn   = trim((string)($_POST['excerpt'] ?? ''));
        $bodyRaw     = trim((string)($_POST['body_raw'] ?? ''));
        $imageAltIn  = trim((string)($_POST['image_alt'] ?? ''));
        $imagePath   = trim((string)($_POST['current_image_path'] ?? 'img/safari/hero-bush-walk.jpg'));

        // Parse headings (## or H3::), quotes (> or QUOTE::), and clean paragraphs
        $blocks = [];
        $lines = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", '', $bodyRaw)))));
        $firstBodyText = '';
        foreach ($lines as $i => $ln) {
            if (str_starts_with($ln, 'H3::')) {
                $blocks[] = ['type' => 'h3', 'text' => trim(substr($ln, 4))];
            } elseif (preg_match('/^#{2,3}\s+(.+)$/', $ln, $hm)) {
                $blocks[] = ['type' => 'h3', 'text' => trim($hm[1])];
            } elseif (str_starts_with($ln, 'QUOTE::')) {
                $blocks[] = ['type' => 'quote', 'text' => trim(substr($ln, 7))];
            } elseif (preg_match('/^>\s+(.+)$/', $ln, $qm)) {
                $blocks[] = ['type' => 'quote', 'text' => trim($qm[1])];
            } else {
                if ($firstBodyText === '') {
                    $firstBodyText = $ln;
                }
                $blocks[] = ['type' => ($i === 0 ? 'lead' : 'p'), 'text' => $ln];
            }
        }

        if ($title === '') {
            $error = 'Please enter an Article Title.';
        } elseif (empty($blocks)) {
            $error = 'Please write your article content before saving.';
        }

        // Auto-generate SEO defaults intelligently if non-technical author leaves fields blank
        $primaryKw = $rawKw !== '' ? Security::clampText($rawKw, 100) : Security::clampText($title, 65);
        $desiredSlug = $slugRaw !== '' ? $slugRaw : ($title ?: $primaryKw);
        $slug = StoriesRepo::uniqueSlug($desiredSlug, $id);

        if ($error === '' && !empty($_FILES['image_file']['name'])) {
            $up = ImageOptimizer::handleUpload($_FILES['image_file'], 'img/uploads/stories', $slug, false, 1400);
            if (!$up['ok']) {
                $error = (string)$up['error'];
            } else {
                $imagePath = (string)$up['path'];
            }
        }

        if ($error === '') {
            $wordCount = max(1, str_word_count(strip_tags($bodyRaw)));
            $autoRead  = max(2, (int)ceil($wordCount / 180)) . ' Min Read';
            $readTime  = $readTimeIn !== '' ? Security::clampText($readTimeIn, 30) : $autoRead;

            $excerpt   = $excerptIn !== ''
                ? Security::clampText($excerptIn, 220)
                : Security::clampText($firstBodyText !== '' ? $firstBodyText : $title, 200);

            $h1 = $h1Input !== '' ? $h1Input : $title;
            $metaTitle = Security::seoTitle($metaTitleIn !== '' ? $metaTitleIn : $title, ' | Chacha Safaris', 60);

            $descSeed = $metaDescIn !== ''
                ? $metaDescIn
                : ($firstBodyText !== '' ? $firstBodyText : ($title . ' — Practical guide from Chacha Safaris in Tanzania & Zanzibar.'));
            $metaDesc = Security::clampText($descSeed, 160);

            $imageAlt = Security::clampText(
                $imageAltIn !== ''
                    ? $imageAltIn
                    : ($rawKw !== '' ? ($title . ' (' . $rawKw . ')') : ($title . ' — Zanzibar & Tanzania guide photo')),
                125
            );

            try {
                $savedId = StoriesRepo::save([
                    'slug'             => $slug,
                    'primary_keyword'  => $primaryKw,
                    'category'         => $category,
                    'title'            => $title,
                    'h1'               => $h1,
                    'meta_title'       => $metaTitle,
                    'meta_description' => $metaDesc,
                    'aeo_answer'       => $aeoAnswer,
                    'author_name'      => 'Chacha The Ambassador Guide',
                    'author_role'      => 'Zanzibar & Mainland Guide',
                    'read_time'        => $readTime,
                    'excerpt'          => $excerpt,
                    'body_blocks'      => $blocks,
                    'image_path'       => $imagePath,
                    'image_alt'        => $imageAlt,
                    'is_published'     => isset($_POST['is_published']) ? 1 : 0,
                ], $id);
                $id = $savedId;
                $story = StoriesRepo::findById($id);
                $success = 'Article saved cleanly! URL slug, SEO limits, and image size (<= 250 KB) verified.';
            } catch (PDOException $ex) {
                $error = 'Database error while saving article: ' . $ex->getMessage();
            }
        }
    }
}

$s = $story ?? [
    'title' => '', 'slug' => '', 'primary_keyword' => '', 'category' => 'Zanzibar Travel Guide • Coast',
    'h1' => '', 'meta_title' => '', 'meta_description' => '', 'aeo_answer' => '',
    'read_time' => '4 Min Read', 'excerpt' => '', 'body_blocks' => [],
    'image_path' => 'img/safari/hero-bush-walk.jpg', 'image_alt' => '', 'is_published' => 1,
];

$bodyTextLines = [];
foreach ($s['body_blocks'] ?? [] as $blk) {
    $tp = $blk['type'] ?? 'p';
    $tx = (string)($blk['text'] ?? '');
    if ($tp === 'h3') {
        $bodyTextLines[] = '## ' . $tx;
    } elseif ($tp === 'quote') {
        $bodyTextLines[] = '> ' . $tx;
    } else {
        $bodyTextLines[] = $tx;
    }
}

// Build lightweight Keyword Overlap Audit index from static 60 packages + other stories
$kwRegistry = [];
foreach (PackagesRepo::filter('', '', true) as $p) {
    $kwRegistry[] = [
        'kind'  => 'Tour Package',
        'title' => $p['title'],
        'kw'    => strtolower($p['primary_keyword']),
        'url'   => app_url('safari/' . $p['slug'] . '/'),
    ];
}
foreach (StoriesRepo::all(false) as $otherSt) {
    if ($id !== null && (int)$otherSt['id'] === $id) {
        continue;
    }
    $kwRegistry[] = [
        'kind'  => 'Existing Story',
        'title' => $otherSt['title'],
        'kw'    => strtolower((string)(($otherSt['primary_keyword'] ?? '') ?: $otherSt['title'])),
        'url'   => app_url('stories/' . $otherSt['slug'] . '/'),
    ];
}

$currentCatInPresets = in_array((string)$s['category'], $presetCategories, true);
$csrf = Security::csrfToken();
admin_render_header($id ? 'Edit Article' : 'Write New Article', 'stories');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px;">
    <a href="<?= $e(app_url('admin/stories.php')) ?>" class="btn btn-sm btn-outline-dark">&larr; Back to Articles</a>
    <?php if ($id && !empty($s['slug'])): ?>
    <a href="<?= $e(app_url('stories/' . $s['slug'] . '/')) ?>" target="_blank" class="btn btn-sm btn-dark">
        <i class="fa fa-external-link mr-1"></i> Preview Live Page
    </a>
    <?php endif; ?>
</div>

<?php if ($error !== ''): ?><div class="alert alert-danger small"><?= $e($error) ?></div><?php endif; ?>
<?php if ($success !== ''): ?><div class="alert alert-success small"><?= $e($success) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="admin-card" id="story-editor-form">
    <input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
    <input type="hidden" name="current_image_path" value="<?= $e($s['image_path']) ?>">

    <div class="alert alert-light border small mb-4">
        <strong class="text-dark">Easy Writing Mode:</strong> Just enter your <strong>Title</strong>, a <strong>Focus Keyword</strong>, upload a <strong>Photo</strong>, and write your story below. URL slugs, image alt text, reading time, and Google character limits (60-char titles &amp; 160-char descriptions) are generated automatically.
    </div>

    <div class="form-row">
        <div class="form-group col-md-7">
            <label class="small font-weight-bold text-uppercase" for="st_title">1. Article Title *</label>
            <input id="st_title" type="text" name="title" class="form-control form-control-lg font-weight-bold" value="<?= $e($s['title']) ?>" placeholder="e.g. Best Months for Mnemba Snorkeling &amp; Calm Water" required>
        </div>

        <div class="form-group col-md-5">
            <label class="small font-weight-bold text-uppercase" for="st_kw">2. Focus Keyword / Main Topic (SEO Smart Check)</label>
            <input id="st_kw" type="text" name="primary_keyword" class="form-control form-control-lg" value="<?= $e($s['primary_keyword'] ?? '') ?>" placeholder="e.g. mnemba snorkeling season">
            <div id="kw-audit-badge" class="small mt-1" style="display:none;"></div>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-6">
            <label class="small font-weight-bold text-uppercase" for="st_cat_preset">3. Topic Category</label>
            <select id="st_cat_preset" name="category_preset" class="form-control">
                <?php foreach ($presetCategories as $catOpt): ?>
                <option value="<?= $e($catOpt) ?>" <?= $s['category'] === $catOpt ? 'selected' : '' ?>><?= $e($catOpt) ?></option>
                <?php endforeach; ?>
                <option value="__custom__" <?= !$currentCatInPresets ? 'selected' : '' ?>>Custom Category...</option>
            </select>
        </div>
        <div class="form-group col-md-6" id="st_cat_custom_wrap" style="<?= $currentCatInPresets ? 'display:none;' : '' ?>">
            <label class="small font-weight-bold text-uppercase" for="st_cat_custom">Custom Category Name</label>
            <input id="st_cat_custom" type="text" name="category" class="form-control" value="<?= $e($s['category']) ?>" placeholder="e.g. Mafia Island • Diving">
        </div>
    </div>

    <div class="form-row align-items-center border p-3 mb-4 bg-light" style="border-radius:4px;">
        <div class="col-md-3 mb-2 mb-md-0 text-center">
            <img id="cover-preview-img" src="<?= $e(app_asset($s['image_path'])) ?>" alt="Cover Preview" class="img-fluid border bg-white" style="max-height:115px;width:100%;object-fit:cover;border-radius:3px;">
        </div>
        <div class="col-md-9">
            <label class="small font-weight-bold text-uppercase mb-1" for="st_img_file">4. Cover Photo (Auto-compressed &le; 250 KB, named automatically)</label>
            <input id="st_img_file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp" class="form-control-file mb-1">
            <div class="small text-muted">Alt text is generated automatically from your title &amp; topic, or you can customize it under SEO settings below.</div>
        </div>
    </div>

    <div class="form-group mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:8px;">
            <label class="small font-weight-bold text-uppercase mb-0" for="st_body">5. Write Your Story *</label>
            <div class="d-flex flex-wrap" style="gap:6px;">
                <button type="button" class="btn btn-sm btn-outline-dark" data-insert-block="heading">+ Section Heading</button>
                <button type="button" class="btn btn-sm btn-outline-dark" data-insert-block="quote">+ Pull Quote</button>
            </div>
        </div>
        <textarea id="st_body" name="body_raw" rows="10" class="form-control" placeholder="Write naturally using blank lines between paragraphs. Use '+ Section Heading' to add sub-headings cleanly." required><?= $e(implode("\n\n", $bodyTextLines)) ?></textarea>
        <div class="d-flex justify-content-between small text-muted mt-1">
            <span>Plain paragraphs work automatically. Lines starting with <code>## </code> become headings; lines starting with <code>&gt; </code> become quotes.</span>
            <span id="live-word-count">0 words</span>
        </div>
    </div>

    <!-- Auto-Generated SEO Settings & Character Limits -->
    <details class="border p-3 mb-4 bg-white" style="border-radius:4px;" <?= $id ? '' : 'open' ?>>
        <summary class="font-weight-bold small text-uppercase" style="cursor:pointer;">
            Smart SEO Settings &amp; Google Preview (Auto-Generated — Edit Only If Desired)
        </summary>
        <div class="pt-3">
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label class="small font-weight-bold" for="st_slug">URL Slug (Auto from Title)</label>
                    <input id="st_slug" type="text" name="slug" class="form-control form-control-sm" value="<?= $e($s['slug']) ?>" placeholder="auto-generated-from-title">
                </div>
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold" for="st_alt">Image Alt Text (Auto-Generated, max 125)</label>
                    <input id="st_alt" type="text" name="image_alt" maxlength="125" class="form-control form-control-sm" value="<?= $e($s['image_alt']) ?>" placeholder="Auto-filled from title &amp; topic">
                </div>
                <div class="form-group col-md-3">
                    <label class="small font-weight-bold" for="st_read">Read Time (Auto)</label>
                    <input id="st_read" type="text" name="read_time" maxlength="30" class="form-control form-control-sm" value="<?= $e($s['read_time']) ?>">
                </div>
            </div>

            <div class="form-group">
                <div class="d-flex justify-content-between">
                    <label class="small font-weight-bold mb-1" for="st_meta_title">SEO Title Tag (Strict 60-char Google limit)</label>
                    <span class="small font-weight-bold" id="cnt-meta-title">0 / 60</span>
                </div>
                <input id="st_meta_title" type="text" name="meta_title" maxlength="60" class="form-control form-control-sm" value="<?= $e($s['meta_title']) ?>" placeholder="Auto-generated within 60 characters">
            </div>

            <div class="form-group">
                <div class="d-flex justify-content-between">
                    <label class="small font-weight-bold mb-1" for="st_meta_desc">SEO Meta Description (Strict 160-char Google limit)</label>
                    <span class="small font-weight-bold" id="cnt-meta-desc">0 / 160</span>
                </div>
                <textarea id="st_meta_desc" name="meta_description" maxlength="160" rows="2" class="form-control form-control-sm" placeholder="Auto-generated summary within 160 characters"><?= $e($s['meta_description']) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold" for="st_excerpt">Short Card Summary (Optional)</label>
                    <input id="st_excerpt" type="text" name="excerpt" maxlength="220" class="form-control form-control-sm" value="<?= $e($s['excerpt']) ?>" placeholder="Auto-extracted from opening paragraph">
                </div>
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold" for="st_takeaway">Top Highlight Note (Optional Callout Box)</label>
                    <input id="st_takeaway" type="text" name="aeo_answer" maxlength="300" class="form-control form-control-sm" value="<?= $e($s['aeo_answer']) ?>" placeholder="Optional quick takeaway box inside article">
                </div>
            </div>

            <!-- Live Google Result Preview -->
            <div class="p-3 border bg-light" style="border-radius:4px;">
                <div class="small text-uppercase font-weight-bold text-muted mb-1">Live Search Result Preview</div>
                <div class="small text-success" id="serp-url">https://chachatheambassadorsafaris.com/stories/<?= $e($s['slug'] ?: 'your-article-slug') ?>/</div>
                <div class="font-weight-bold" style="color:#1a0dab;font-size:17px;line-height:1.3;" id="serp-title"><?= $e($s['meta_title'] ?: 'Your Article Title | Chacha Safaris') ?></div>
                <div class="small text-muted mt-1" id="serp-desc"><?= $e($s['meta_description'] ?: 'Your concise meta description appears here automatically within 160 characters.') ?></div>
            </div>
        </div>
    </details>

    <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap:12px;">
        <label class="mb-0 font-weight-bold"><input type="checkbox" name="is_published" <?= (int)$s['is_published'] === 1 ? 'checked' : '' ?>> Publish immediately on live website</label>
        <button type="submit" class="btn-ochre px-4 py-2"><i class="fa fa-save"></i> Save &amp; Publish Article</button>
    </div>
</form>

<script>
(function () {
  var kwRegistry = <?= json_encode($kwRegistry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

  var titleEl = document.getElementById('st_title');
  var kwEl = document.getElementById('st_kw');
  var slugEl = document.getElementById('st_slug');
  var metaTitleEl = document.getElementById('st_meta_title');
  var metaDescEl = document.getElementById('st_meta_desc');
  var altEl = document.getElementById('st_alt');
  var readEl = document.getElementById('st_read');
  var bodyEl = document.getElementById('st_body');
  var kwBadge = document.getElementById('kw-audit-badge');
  var catSel = document.getElementById('st_cat_preset');
  var catWrap = document.getElementById('st_cat_custom_wrap');
  var fileEl = document.getElementById('st_img_file');
  var previewImg = document.getElementById('cover-preview-img');

  [slugEl, metaTitleEl, metaDescEl, altEl, readEl].forEach(function (el) {
    if (el && el.value.trim() !== '') el.dataset.manual = '1';
    if (el) {
      el.addEventListener('input', function () {
        el.dataset.manual = el.value.trim() !== '' ? '1' : '';
        updateCountersAndPreview();
      });
    }
  });

  function slugify(txt) {
    return (txt || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  }

  function clampWords(txt, max) {
    var clean = (txt || '').replace(/\s+/g, ' ').trim();
    if (clean.length <= max) return clean;
    var slice = clean.slice(0, max);
    var sp = slice.lastIndexOf(' ');
    if (sp > max * 0.6) slice = slice.slice(0, sp);
    return slice.replace(/[\s,;:-]+$/, '');
  }

  function makeAutoTitle(title) {
    var t = (title || '').replace(/\s+/g, ' ').trim();
    if (!t) return '';
    if (t.length <= 60 && t.toLowerCase().indexOf('chacha') === -1 && (t + ' | Chacha Safaris').length <= 60) {
      return t + ' | Chacha Safaris';
    }
    return clampWords(t, 60);
  }

  function firstSentence(bodyText) {
    var lines = (bodyText || '').split(/\n+/).map(function (l) { return l.trim(); }).filter(function (l) {
      return l && l.indexOf('## ') !== 0 && l.indexOf('> ') !== 0 && l.indexOf('H3::') !== 0 && l.indexOf('QUOTE::') !== 0;
    });
    return lines[0] || '';
  }

  function checkKeywordOverlap() {
    var probe = (kwEl.value || titleEl.value || '').toLowerCase().trim();
    if (probe.length < 4) {
      kwBadge.style.display = 'none';
      return;
    }
    var stop = { 'and':1, 'the':1, 'for':1, 'with':1, 'in':1, 'of':1, 'to':1, 'on':1, 'best':1, 'guide':1, 'tips':1, 'a':1 };
    var pWords = probe.split(/[^a-z0-9]+/).filter(function (w) { return w.length > 2 && !stop[w]; });
    var bestMatch = null;
    var bestScore = 0;

    kwRegistry.forEach(function (entry) {
      if (entry.kw === probe) {
        bestMatch = entry; bestScore = 1; return;
      }
      if (!pWords.length) return;
      var hits = 0;
      pWords.forEach(function (w) {
        if (entry.kw.indexOf(w) !== -1 || entry.title.toLowerCase().indexOf(w) !== -1) hits++;
      });
      var ratio = hits / pWords.length;
      if (ratio >= 0.75 && hits >= 2 && ratio > bestScore) {
        bestMatch = entry;
        bestScore = ratio;
      }
    });

    kwBadge.style.display = 'block';
    kwBadge.textContent = '';
    if (bestMatch) {
      kwBadge.className = 'small mt-1 text-warning font-weight-bold';
      var ico = document.createElement('i');
      ico.className = 'fa fa-exclamation-triangle mr-1';
      kwBadge.appendChild(ico);
      kwBadge.appendChild(document.createTextNode(' Similar topic exists in ' + bestMatch.kind + ': "' + bestMatch.title + '". Aim for a seasonal or how-to angle & link to '));
      var lnk = document.createElement('a');
      lnk.href = bestMatch.url;
      lnk.target = '_blank';
      lnk.textContent = bestMatch.url;
      kwBadge.appendChild(lnk);
    } else {
      kwBadge.className = 'small mt-1 text-success font-weight-bold';
      var okIco = document.createElement('i');
      okIco.className = 'fa fa-check-circle mr-1';
      kwBadge.appendChild(okIco);
      kwBadge.appendChild(document.createTextNode(' Unique focus keyword — zero overlap with existing tours or stories.'));
    }
  }

  function syncAutoFields() {
    var title = titleEl.value.trim();
    var kw = kwEl.value.trim();
    var body = bodyEl.value.trim();

    if (!slugEl.dataset.manual) {
      slugEl.value = slugify(title || kw);
    }
    if (!metaTitleEl.dataset.manual) {
      metaTitleEl.value = makeAutoTitle(title || kw);
    }
    if (!altEl.dataset.manual) {
      altEl.value = clampWords(title ? (kw ? title + ' (' + kw + ')' : title + ' — Chacha Safaris guide') : '', 125);
    }
    var lead = firstSentence(body);
    if (!metaDescEl.dataset.manual) {
      var seed = lead || (title ? title + ' — Travel notes from Chacha Safaris in Tanzania & Zanzibar.' : '');
      metaDescEl.value = clampWords(seed, 160);
    }
    var words = body ? body.split(/\s+/).filter(Boolean).length : 0;
    document.getElementById('live-word-count').textContent = words + ' words';
    if (!readEl.dataset.manual) {
      readEl.value = Math.max(2, Math.ceil(words / 180)) + ' Min Read';
    }

    updateCountersAndPreview();
  }

  function updateCountersAndPreview() {
    var mtLen = metaTitleEl.value.length;
    var mdLen = metaDescEl.value.length;
    var cntT = document.getElementById('cnt-meta-title');
    var cntD = document.getElementById('cnt-meta-desc');

    cntT.textContent = mtLen + ' / 60';
    cntT.className = 'small font-weight-bold ' + (mtLen > 56 ? 'text-warning' : (mtLen >= 30 ? 'text-success' : 'text-muted'));
    cntD.textContent = mdLen + ' / 160';
    cntD.className = 'small font-weight-bold ' + (mdLen > 155 ? 'text-warning' : (mdLen >= 100 ? 'text-success' : 'text-muted'));

    document.getElementById('serp-url').textContent = 'https://chachatheambassadorsafaris.com/stories/' + (slugEl.value || 'your-article-slug') + '/';
    document.getElementById('serp-title').textContent = metaTitleEl.value || 'Your Article Title | Chacha Safaris';
    document.getElementById('serp-desc').textContent = metaDescEl.value || 'Your meta description appears here automatically within 160 characters.';
  }

  [titleEl, kwEl, bodyEl].forEach(function (el) {
    if (el) {
      el.addEventListener('input', function () {
        syncAutoFields();
        checkKeywordOverlap();
      });
    }
  });

  if (catSel && catWrap) {
    catSel.addEventListener('change', function () {
      catWrap.style.display = catSel.value === '__custom__' ? 'block' : 'none';
    });
  }

  if (fileEl && previewImg) {
    fileEl.addEventListener('change', function () {
      var f = fileEl.files && fileEl.files[0];
      if (!f) return;
      var reader = new FileReader();
      reader.onload = function (ev) { previewImg.src = ev.target.result; };
      reader.readAsDataURL(f);
    });
  }

  Array.prototype.forEach.call(document.querySelectorAll('[data-insert-block]'), function (btn) {
    btn.addEventListener('click', function () {
      var kind = btn.getAttribute('data-insert-block');
      var snippet = kind === 'heading' ? '\n\n## Section Heading\nWrite your details here.\n' : '\n\n> Add a short field quote here.\n';
      var start = bodyEl.selectionStart || bodyEl.value.length;
      bodyEl.value = bodyEl.value.slice(0, start) + snippet + bodyEl.value.slice(start);
      bodyEl.focus();
      syncAutoFields();
    });
  });

  syncAutoFields();
  checkKeywordOverlap();
})();
</script>

<?php admin_render_footer(); ?>
