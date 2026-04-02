<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = getCategory($id);

if (!$category) {
    header('Location: /admin/categories.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $image = trim($_POST['image'] ?? '');
        
        if (empty($name)) {
            $error = 'Category name is required';
        } else {
            if (updateCategory($id, $name, $description, $image)) {
                header('Location: /admin/categories.php?success=1');
                exit;
            } else {
                $error = 'Failed to update category';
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
    <title>Edit Category | Comfort247 Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/admin/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Edit Category</h1>
                <a href="/admin/categories.php" class="btn btn-secondary">Back to Categories</a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <?php echo csrfField(); ?>
                        <div class="form-group">
                            <label class="form-label" for="name">Category Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required value="<?php echo htmlspecialchars($category['name']); ?>" data-testid="input-category-name">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" data-testid="input-description"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Category Image</label>
                            <div class="image-upload-wrapper">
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
                                    <input type="file" id="file-input" name="image_file" accept="image/*" style="display: none;" data-testid="input-file-upload">
                                    <?php if (!empty($category['image'])): ?>
                                    <img id="upload-preview" class="image-preview" src="<?php echo htmlspecialchars($category['image']); ?>" style="display: block;">
                                    <?php else: ?>
                                    <img id="upload-preview" class="image-preview" style="display: none;">
                                    <?php endif; ?>
                                </div>
                                <div class="upload-content" id="url-tab">
                                    <input type="url" id="image-url" class="form-control" placeholder="https://..." value="<?php echo htmlspecialchars($category['image'] ?? ''); ?>" data-testid="input-image-url">
                                </div>
                                <input type="hidden" id="image" name="image" value="<?php echo htmlspecialchars($category['image'] ?? ''); ?>" data-testid="input-image">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" data-testid="button-save-category">Update Category</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        const tabs = document.querySelectorAll('.upload-tab');
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                document.querySelectorAll('.upload-content').forEach(c => c.classList.remove('active'));
                document.getElementById(this.dataset.tab + '-tab').classList.add('active');
            });
        });

        const fileUploadArea = document.getElementById('file-upload-area');
        const fileInput = document.getElementById('file-input');
        const uploadPreview = document.getElementById('upload-preview');
        const imageField = document.getElementById('image');
        const imageUrlInput = document.getElementById('image-url');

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
                fileInput.files = e.dataTransfer.files;
                uploadFile(e.dataTransfer.files[0]);
            }
        });

        fileInput.addEventListener('change', function() {
            if (this.files.length) uploadFile(this.files[0]);
        });

        imageUrlInput.addEventListener('input', function() {
            imageField.value = this.value;
        });

        async function uploadFile(file) {
            const formData = new FormData();
            formData.append('image', file);
            fileUploadArea.innerHTML = '<p>Uploading...</p>';
            try {
                const response = await fetch('/admin/upload.php', { method: 'POST', body: formData });
                const data = await response.json();
                if (data.success) {
                    imageField.value = data.url;
                    uploadPreview.src = data.url;
                    uploadPreview.style.display = 'block';
                    fileUploadArea.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--success)" stroke-width="1.5">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <p style="color: var(--success);">Image uploaded!</p>
                        <p style="font-size: 12px;">Click to change</p>
                    `;
                } else {
                    alert(data.error || 'Upload failed');
                    resetUploadArea();
                }
            } catch (err) {
                alert('Upload failed');
                resetUploadArea();
            }
        }

        function resetUploadArea() {
            fileUploadArea.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="17 8 12 3 7 8"></polyline>
                    <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                <p><span>Click to upload</span> or drag and drop</p>
                <p style="font-size: 12px; color: var(--gray-400);">PNG, JPG, GIF up to 5MB</p>
            `;
        }
    </script>
</body>
</html>
