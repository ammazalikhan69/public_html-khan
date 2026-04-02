<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($id);

if (!$product) {
    header('Location: /admin/products.php');
    exit;
}

$error = '';
$categories = getCategories();
$allSubcategories = getSubcategories();

$colors = $product['colors'];
if (is_array($colors)) {
    $colors = implode(',', $colors);
}

$existingImages = $product['images'] ?? ($product['image'] ? [$product['image']] : []);
$existingCategories = $product['categories'] ?? ($product['category'] ? [$product['category']] : []);
$existingSubcategories = $product['subcategories'] ?? ($product['subcategory'] ? [$product['subcategory']] : []);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (int)(floatval($_POST['price'] ?? 0) * 100);
        $monthlyPrice = trim($_POST['monthly_price'] ?? '');
        $imagesJson = $_POST['images'] ?? '[]';
        $images = json_decode($imagesJson, true) ?: [];
        $selectedCategories = $_POST['categories'] ?? [];
        $selectedSubcategories = $_POST['subcategories'] ?? [];
        $colorsInput = trim($_POST['colors'] ?? '');
        $colorImagesJson = $_POST['color_images'] ?? '{}';
        $colorImages = json_decode($colorImagesJson, true) ?: [];
        $sizeVariationsJson = $_POST['size_variations'] ?? '[]';
        $sizeVariations = json_decode($sizeVariationsJson, true) ?: [];
        $category = !empty($selectedCategories) ? $selectedCategories[0] : '';
        $subcategory = !empty($selectedSubcategories) ? $selectedSubcategories[0] : '';
        
        if (empty($name) || empty($price)) {
            $error = 'Name and price are required';
        } else {
            $colorsArray = array_map('trim', explode(',', $colorsInput));
            if (updateProduct($id, $name, $description, $price, $monthlyPrice, $images, $category, $colorsArray, $subcategory, $selectedCategories, $selectedSubcategories, $colorImages, $sizeVariations)) {
                header('Location: /admin/products.php?success=1');
                exit;
            } else {
                $error = 'Failed to update product';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Edit Product</h1>
                <a href="/admin/products.php" class="btn btn-secondary">Back to Products</a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data" id="product-form">
                        <?php echo csrfField(); ?>
                        <div class="form-group">
                            <label class="form-label" for="name">Product Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required value="<?php echo htmlspecialchars($product['name']); ?>" data-testid="input-product-name">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Categories</label>
                            <p style="font-size: 13px; color: var(--gray-500); margin-bottom: 8px;">Select one or more categories this product belongs to.</p>
                            <div class="checkbox-grid" id="categories-grid">
                                <?php foreach ($categories as $cat): ?>
                                <label class="checkbox-card">
                                    <input type="checkbox" name="categories[]" value="<?php echo htmlspecialchars($cat['name']); ?>" <?php echo in_array($cat['name'], $existingCategories) ? 'checked' : ''; ?> onchange="updateSubcategoryCheckboxes()">
                                    <span class="checkbox-label"><?php echo htmlspecialchars($cat['name']); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="form-group" id="subcategory-group" style="display: none;">
                            <label class="form-label">Subcategories</label>
                            <p style="font-size: 13px; color: var(--gray-500); margin-bottom: 8px;">Select subcategories for the chosen categories.</p>
                            <div class="checkbox-grid" id="subcategories-grid"></div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="8" data-testid="input-description"><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="price">Price (£) *</label>
                                <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" required value="<?php echo $product['price'] / 100; ?>" data-testid="input-price">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="monthly_price">Monthly Price Text</label>
                                <input type="text" id="monthly_price" name="monthly_price" class="form-control" value="<?php echo htmlspecialchars($product['monthlyPrice']); ?>" data-testid="input-monthly">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="colors">Colors (comma-separated hex codes)</label>
                            <input type="text" id="colors" name="colors" class="form-control" value="<?php echo htmlspecialchars($colors); ?>" data-testid="input-colors">
                            <div class="color-preview" id="color-preview"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">General Product Images</label>
                            <p style="font-size: 13px; color: var(--gray-500); margin-bottom: 12px;">Default images shown when no colour is selected. The first image will be the main product image.</p>
                            
                            <div class="multi-image-container">
                                <div class="image-gallery" id="image-gallery"></div>
                                
                                <div class="add-image-section">
                                    <div class="image-upload-tabs">
                                        <button type="button" class="upload-tab active" data-tab="upload">Upload Image</button>
                                        <button type="button" class="upload-tab" data-tab="url">Image URL</button>
                                    </div>
                                    <div class="upload-content active" id="upload-tab">
                                        <div class="file-upload-area" id="file-upload-area">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="17 8 12 3 7 8"></polyline>
                                                <line x1="12" y1="3" x2="12" y2="15"></line>
                                            </svg>
                                            <p><span>Click to upload</span> or drag and drop</p>
                                            <p style="font-size: 12px; color: var(--gray-400);">PNG, JPG, GIF up to 5MB</p>
                                        </div>
                                        <input type="file" id="file-input" accept="image/*" multiple style="display: none;" data-testid="input-file-upload">
                                    </div>
                                    <div class="upload-content" id="url-tab">
                                        <div class="url-add-row">
                                            <input type="url" id="image-url" class="form-control" placeholder="https://..." data-testid="input-image-url">
                                            <button type="button" class="btn btn-primary btn-sm" id="add-url-btn">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="images" name="images" value="<?php echo htmlspecialchars(json_encode($existingImages)); ?>" data-testid="input-images">
                        </div>

                        <div class="form-group" id="color-images-section" style="display: none;">
                            <label class="form-label">Images Per Colour</label>
                            <p style="font-size: 13px; color: var(--gray-500); margin-bottom: 12px;">Upload images specific to each colour. When a customer selects a colour, these images will be shown instead of the general images.</p>
                            <div id="color-images-container"></div>
                            <input type="hidden" id="color_images" name="color_images" value="<?php echo htmlspecialchars(json_encode($product['color_images'] ?? new stdClass())); ?>" data-testid="input-color-images">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Size Variations</label>
                            <p style="font-size: 13px; color: var(--gray-500); margin-bottom: 12px;">Add different sizes with their own prices. If no sizes are added, the base price above will be used.</p>
                            <div id="size-variations-list"></div>
                            <button type="button" class="btn btn-secondary btn-sm" id="add-size-btn" data-testid="button-add-size" style="margin-top: 8px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px; vertical-align: middle;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                Add Size
                            </button>
                            <input type="hidden" id="size_variations" name="size_variations" value="<?php echo htmlspecialchars(json_encode($product['size_variations'] ?? [])); ?>" data-testid="input-size-variations">
                        </div>
                        
                        <button type="submit" class="btn btn-primary" data-testid="button-save-product">Update Product</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        const subcategoriesData = <?php echo json_encode($allSubcategories); ?>;
        const categoriesData = <?php echo json_encode($categories); ?>;
        const existingSubcategories = <?php echo json_encode($existingSubcategories); ?>;
        
        let initialLoad = true;
        function updateSubcategoryCheckboxes() {
            const checkedCategories = [...document.querySelectorAll('input[name="categories[]"]:checked')].map(cb => cb.value);
            const subcategoryGroup = document.getElementById('subcategory-group');
            const subcategoriesGrid = document.getElementById('subcategories-grid');
            
            const selectedCatIds = categoriesData.filter(c => checkedCategories.includes(c.name)).map(c => c.id);
            const subs = subcategoriesData.filter(s => selectedCatIds.includes(s.category_id));
            
            if (subs.length > 0) {
                const currentChecked = [...document.querySelectorAll('input[name="subcategories[]"]:checked')].map(cb => cb.value);
                const checkedSet = initialLoad ? existingSubcategories : currentChecked;
                subcategoriesGrid.innerHTML = subs.map(s => {
                    const checked = checkedSet.includes(s.name) ? ' checked' : '';
                    const catName = categoriesData.find(c => c.id === s.category_id)?.name || '';
                    return `<label class="checkbox-card">
                        <input type="checkbox" name="subcategories[]" value="${s.name}"${checked}>
                        <span class="checkbox-label">${s.name}</span>
                        <span class="checkbox-meta">${catName}</span>
                    </label>`;
                }).join('');
                subcategoryGroup.style.display = 'block';
            } else {
                subcategoriesGrid.innerHTML = '';
                subcategoryGroup.style.display = 'none';
            }
            initialLoad = false;
        }
        
        updateSubcategoryCheckboxes();
        
        let productImages = <?php echo json_encode($existingImages); ?>;
        let colorImagesData = <?php echo json_encode($product['color_images'] ?? new stdClass()); ?>;
        if (!colorImagesData || typeof colorImagesData !== 'object' || Array.isArray(colorImagesData)) colorImagesData = {};
        const imageGallery = document.getElementById('image-gallery');
        const imagesField = document.getElementById('images');
        const colorImagesField = document.getElementById('color_images');
        
        function renderGallery() {
            imageGallery.innerHTML = productImages.map((url, index) => `
                <div class="gallery-item ${index === 0 ? 'main' : ''}" data-index="${index}">
                    <img src="${url}" alt="Product image ${index + 1}">
                    <div class="gallery-item-actions">
                        ${index > 0 ? `<button type="button" class="gallery-btn move-left" title="Move left" onclick="moveImage(${index}, -1)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>` : ''}
                        ${index < productImages.length - 1 ? `<button type="button" class="gallery-btn move-right" title="Move right" onclick="moveImage(${index}, 1)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>` : ''}
                        <button type="button" class="gallery-btn remove" title="Remove" onclick="removeImage(${index})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                    ${index === 0 ? '<span class="main-badge">Main</span>' : ''}
                </div>
            `).join('');
            imagesField.value = JSON.stringify(productImages);
        }
        
        function addImage(url) {
            if (url && !productImages.includes(url)) {
                productImages.push(url);
                renderGallery();
            }
        }
        
        function removeImage(index) {
            productImages.splice(index, 1);
            renderGallery();
        }
        
        function moveImage(index, direction) {
            const newIndex = index + direction;
            if (newIndex >= 0 && newIndex < productImages.length) {
                [productImages[index], productImages[newIndex]] = [productImages[newIndex], productImages[index]];
                renderGallery();
            }
        }
        
        renderGallery();

        function updateColorImagesField() {
            colorImagesField.value = JSON.stringify(colorImagesData);
        }

        function renderColorImageGallery(colorKey) {
            const safeKey = CSS.escape(colorKey);
            const galleryId = 'color-gallery-' + safeKey;
            const imgs = colorImagesData[colorKey] || [];
            const container = document.getElementById(galleryId);
            if (!container) return;
            container.innerHTML = imgs.map((url, index) => `
                <div class="gallery-item" data-index="${index}">
                    <img src="${url}" alt="Colour image ${index + 1}">
                    <div class="gallery-item-actions">
                        ${index > 0 ? `<button type="button" class="gallery-btn move-left" title="Move left" onclick="moveColorImage('${colorKey.replace(/'/g, "\\'")}', ${index}, -1)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>` : ''}
                        ${index < imgs.length - 1 ? `<button type="button" class="gallery-btn move-right" title="Move right" onclick="moveColorImage('${colorKey.replace(/'/g, "\\'")}', ${index}, 1)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>` : ''}
                        <button type="button" class="gallery-btn remove" title="Remove" onclick="removeColorImage('${colorKey.replace(/'/g, "\\'")}', ${index})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                </div>
            `).join('');
            updateColorImagesField();
        }

        function addColorImage(colorKey, url) {
            if (!colorImagesData[colorKey]) colorImagesData[colorKey] = [];
            if (url && !colorImagesData[colorKey].includes(url)) {
                colorImagesData[colorKey].push(url);
                renderColorImageGallery(colorKey);
            }
        }

        function removeColorImage(colorKey, index) {
            if (colorImagesData[colorKey]) {
                colorImagesData[colorKey].splice(index, 1);
                renderColorImageGallery(colorKey);
            }
        }

        function moveColorImage(colorKey, index, direction) {
            const imgs = colorImagesData[colorKey];
            if (!imgs) return;
            const newIndex = index + direction;
            if (newIndex >= 0 && newIndex < imgs.length) {
                [imgs[index], imgs[newIndex]] = [imgs[newIndex], imgs[index]];
                renderColorImageGallery(colorKey);
            }
        }

        function buildColorImageSections() {
            const colorsInput = document.getElementById('colors').value;
            const colors = colorsInput.split(',').map(c => c.trim()).filter(c => c);
            const container = document.getElementById('color-images-container');
            const section = document.getElementById('color-images-section');

            if (colors.length === 0) {
                container.innerHTML = '';
                section.style.display = 'none';
                return;
            }

            section.style.display = 'block';

            const oldKeys = Object.keys(colorImagesData);
            const newKeys = colors;
            oldKeys.forEach(k => {
                if (!newKeys.includes(k)) delete colorImagesData[k];
            });
            newKeys.forEach(k => {
                if (!colorImagesData[k]) colorImagesData[k] = [];
            });

            container.innerHTML = colors.map(color => {
                const safeKey = CSS.escape(color);
                return `
                <div class="multi-image-container" style="margin-bottom: 16px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                        <div style="width: 28px; height: 28px; border-radius: 50%; border: 2px solid #d4d4d4; background-color: ${color};"></div>
                        <strong style="font-size: 14px;">${color}</strong>
                    </div>
                    <div class="image-gallery" id="color-gallery-${safeKey}"></div>
                    <div class="add-image-section">
                        <div class="image-upload-tabs">
                            <button type="button" class="upload-tab active" onclick="switchColorTab(this, 'upload')">Upload Image</button>
                            <button type="button" class="upload-tab" onclick="switchColorTab(this, 'url')">Image URL</button>
                        </div>
                        <div class="upload-content active color-upload-panel" data-color="${color}">
                            <div class="file-upload-area" onclick="document.getElementById('color-file-${safeKey}').click()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                <p><span>Click to upload</span> or drag and drop</p>
                                <p style="font-size: 12px; color: var(--gray-400);">PNG, JPG, GIF up to 5MB</p>
                            </div>
                            <input type="file" id="color-file-${safeKey}" accept="image/*" multiple style="display: none;" onchange="uploadColorFiles('${color.replace(/'/g, "\\'")}', this.files)">
                        </div>
                        <div class="upload-content color-url-panel" data-color="${color}">
                            <div class="url-add-row">
                                <input type="url" class="form-control" placeholder="https://..." id="color-url-${safeKey}">
                                <button type="button" class="btn btn-primary btn-sm" onclick="addColorImageFromUrl('${color.replace(/'/g, "\\'")}')">Add</button>
                            </div>
                        </div>
                    </div>
                </div>`;
            }).join('');

            colors.forEach(color => renderColorImageGallery(color));
            updateColorImagesField();
        }

        function switchColorTab(btn, type) {
            const section = btn.closest('.add-image-section');
            section.querySelectorAll('.upload-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            section.querySelectorAll('.upload-content').forEach(c => c.classList.remove('active'));
            if (type === 'upload') {
                section.querySelector('.color-upload-panel').classList.add('active');
            } else {
                section.querySelector('.color-url-panel').classList.add('active');
            }
        }

        function addColorImageFromUrl(colorKey) {
            const safeKey = CSS.escape(colorKey);
            const input = document.getElementById('color-url-' + safeKey);
            const url = input.value.trim();
            if (url) {
                addColorImage(colorKey, url);
                input.value = '';
            }
        }

        async function uploadColorFiles(colorKey, files) {
            for (const file of files) {
                try {
                    const formData = new FormData();
                    formData.append('image', file);
                    const response = await fetch('/admin/upload.php', { method: 'POST', body: formData });
                    const data = await response.json();
                    if (data.success) {
                        addColorImage(colorKey, data.url);
                    } else {
                        alert(data.error || 'Upload failed for ' + file.name);
                    }
                } catch (err) {
                    alert('Upload failed for ' + file.name);
                }
            }
        }

        function updateColorPreview() {
            const preview = document.getElementById('color-preview');
            const colors = document.getElementById('colors').value.split(',').map(c => c.trim()).filter(c => c);
            preview.innerHTML = colors.map(c => `<div class="color-dot" style="background-color: ${c}"></div>`).join('');
        }

        let colorDebounce;
        document.getElementById('colors').addEventListener('input', function() {
            updateColorPreview();
            clearTimeout(colorDebounce);
            colorDebounce = setTimeout(buildColorImageSections, 500);
        });
        updateColorPreview();
        buildColorImageSections();

        document.querySelectorAll('.add-image-section > .image-upload-tabs .upload-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const section = this.closest('.add-image-section');
                section.querySelectorAll('.image-upload-tabs .upload-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                section.querySelectorAll(':scope > .upload-content').forEach(c => c.classList.remove('active'));
                document.getElementById(this.dataset.tab + '-tab').classList.add('active');
            });
        });

        const fileUploadArea = document.getElementById('file-upload-area');
        const fileInput = document.getElementById('file-input');
        const imageUrlInput = document.getElementById('image-url');
        const addUrlBtn = document.getElementById('add-url-btn');

        fileUploadArea.addEventListener('click', () => fileInput.click());
        fileUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileUploadArea.style.borderColor = 'var(--primary)';
        });
        fileUploadArea.addEventListener('dragleave', () => {
            fileUploadArea.style.borderColor = 'var(--gray-300)';
        });
        fileUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            fileUploadArea.style.borderColor = 'var(--gray-300)';
            if (e.dataTransfer.files.length) {
                uploadFiles(e.dataTransfer.files);
            }
        });

        fileInput.addEventListener('change', function() {
            if (this.files.length) uploadFiles(this.files);
        });
        
        addUrlBtn.addEventListener('click', function() {
            const url = imageUrlInput.value.trim();
            if (url) {
                addImage(url);
                imageUrlInput.value = '';
            }
        });
        
        imageUrlInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addUrlBtn.click();
            }
        });

        async function uploadFiles(files) {
            const originalContent = fileUploadArea.innerHTML;
            fileUploadArea.innerHTML = '<p>Uploading...</p>';
            
            for (const file of files) {
                try {
                    const formData = new FormData();
                    formData.append('image', file);
                    
                    const response = await fetch('/admin/upload.php', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();
                    
                    if (data.success) {
                        addImage(data.url);
                    } else {
                        alert(data.error || 'Upload failed for ' + file.name);
                    }
                } catch (err) {
                    console.error('Upload error:', err);
                    alert('Upload failed for ' + file.name);
                }
            }
            
            fileUploadArea.innerHTML = originalContent;
            fileInput.value = '';
        }

        let sizeVariations = <?php echo json_encode($product['size_variations'] ?? []); ?>;
        if (!Array.isArray(sizeVariations)) sizeVariations = [];
        const sizeVariationsField = document.getElementById('size_variations');
        const sizeVariationsList = document.getElementById('size-variations-list');

        function renderSizeVariations() {
            sizeVariationsList.innerHTML = sizeVariations.map((sv, index) => `
                <div class="size-variation-row" data-testid="size-row-${index}">
                    <input type="text" class="form-control" placeholder="Size name (e.g. Small, Medium, Large)" value="${sv.name}" onchange="updateSizeVariation(${index}, 'name', this.value)" data-testid="input-size-name-${index}">
                    <div class="size-price-input">
                        <span class="size-currency">&pound;</span>
                        <input type="number" class="form-control" step="0.01" min="0" placeholder="Price" value="${sv.price}" onchange="updateSizeVariation(${index}, 'price', this.value)" data-testid="input-size-price-${index}">
                    </div>
                    <button type="button" class="btn-icon-remove" onclick="removeSizeVariation(${index})" title="Remove size" data-testid="button-remove-size-${index}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
            `).join('');
            sizeVariationsField.value = JSON.stringify(sizeVariations);
        }

        function updateSizeVariation(index, field, value) {
            sizeVariations[index][field] = field === 'price' ? parseFloat(value) || 0 : value;
            sizeVariationsField.value = JSON.stringify(sizeVariations);
        }

        function removeSizeVariation(index) {
            sizeVariations.splice(index, 1);
            renderSizeVariations();
        }

        document.getElementById('add-size-btn').addEventListener('click', function() {
            sizeVariations.push({ name: '', price: 0 });
            renderSizeVariations();
        });

        renderSizeVariations();
    </script>
</body>
</html>
