<?php
$pageTitle = 'My Portfolio | ' . $name;
$currentPage = 'projects';
require __DIR__ . '/includes/header.php';
?>

    <section class="projects-hero">
        <div class="container">
            <h1>Created Projects and Activities</h1>
            <p>Explore my collection of created projects, academic activities, and hands-on learning experiences</p>
        </div>
    </section>


    <section class="project-categories">
        <div class="container">
            <div class="content-card">
                <h2>Projects and Activities</h2>
                <div class="dynamic-controls">
                    <button id="addItem" class="btn">Add New Item</button>
                </div>
                <div id="dynamicGrid" class="category-grid">
                    <div class="category-card" data-type="project">
                        <div class="category-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h3>Projects</h3>
                        <p>Academic and personal projects showcasing technical skills and learning outcomes</p>
                        <div class="file-upload-area">
                            <input type="file" id="projectFiles" multiple accept=".pdf,.doc,.docx,.zip,.rar,.txt,.html,.css,.js,.py,.java,.cpp,.c" style="display: none;">
                            <button class="btn-upload" onclick="document.getElementById('projectFiles').click()">
                                <i class="fas fa-upload"></i> Upload Files/Folders
                            </button>
                        </div>
                        <div class="uploaded-files" id="projectFilesList"></div>
                    </div>
                    <div class="category-card" data-type="activity">
                        <div class="category-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Activities</h3>
                        <p>Extracurricular activities, workshops, and hands-on learning experiences</p>
                        <div class="file-upload-area">
                            <input type="file" id="activityFiles" multiple accept=".pdf,.doc,.docx,.zip,.rar,.txt,.html,.css,.js,.py,.java,.cpp,.c" style="display: none;">
                            <button class="btn-upload" onclick="document.getElementById('activityFiles').click()">
                                <i class="fas fa-upload"></i> Upload Files/Folders
                            </button>
                        </div>
                        <div class="uploaded-files" id="activityFilesList"></div>
                    </div>
                </div>
        </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script>
    function handleFileUpload(inputId, listId) {
        const fileInput = document.getElementById(inputId);
        const fileList = document.getElementById(listId);
        
        fileInput.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            
            files.forEach(file => {
                const fileItem = document.createElement('div');
                fileItem.className = 'file-item';
                fileItem.innerHTML = `
                    <div class="file-info">
                        <i class="fas fa-file"></i>
                        <span class="file-name">${file.name}</span>
                        <span class="file-size">(${formatFileSize(file.size)})</span>
                    </div>
                    <div class="file-actions">
                        <button class="btn-download" onclick="downloadFile('${file.name}')">
                            <i class="fas fa-download"></i>
                        </button>
                        <button class="btn-remove" onclick="removeFile(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
                fileList.appendChild(fileItem);
            });
        });
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    function downloadFile(fileName) {
        alert(`Downloading ${fileName}`);
    }

    function removeFile(button) {
        if (confirm('Are you sure you want to remove this file?')) {
            button.closest('.file-item').remove();
        }
    }

    document.getElementById('addItem').addEventListener('click', function() {
        const grid = document.getElementById('dynamicGrid');
        const newItem = document.createElement('div');
        newItem.className = 'category-card';
        newItem.setAttribute('data-type', 'custom');
        
        const containerId = 'container' + Date.now();
        const listId = 'list' + Date.now();
        
        newItem.innerHTML = `
            <div class="category-icon">
                <i class="fas fa-folder"></i>
            </div>
            <h3 contenteditable="true">New Container</h3>
            <p contenteditable="true">Click to edit description</p>
            <div class="file-upload-area">
                <input type="file" id="${containerId}" multiple accept=".pdf,.doc,.docx,.zip,.rar,.txt,.html,.css,.js,.py,.java,.cpp,.c" style="display: none;">
                <button class="btn-upload" onclick="document.getElementById('${containerId}').click()">
                    <i class="fas fa-upload"></i> Upload Files/Folders
                </button>
            </div>
            <div class="uploaded-files" id="${listId}"></div>
            <div class="item-controls">
                <button class="btn-delete" onclick="removeContainer(this)">Delete Container</button>
            </div>
        `;
        
        grid.appendChild(newItem);
        handleFileUpload(containerId, listId);
    });

    function removeContainer(button) {
        if (confirm('Are you sure you want to delete this container?')) {
            button.closest('.category-card').remove();
        }
    }

    handleFileUpload('projectFiles', 'projectFilesList');
    handleFileUpload('activityFiles', 'activityFilesList');
</script>


