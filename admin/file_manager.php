<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Media Manager';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$msg = '';
$err = '';

$uploadDir = __DIR__ . '/../uploads/';
// Create if doesn't exist
if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

// VULNERABILITY: Unrestricted File Upload
if (isset($_POST['upload'])) {
    $targetFile = $uploadDir . basename($_FILES["fileToUpload"]["name"]);
    
    // NO VALIDATION: Any file extension allowed (php, exe, etc.)
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
        $msg = "File uploaded successfully: <a href='../uploads/".htmlspecialchars(basename($_FILES["fileToUpload"]["name"]))."' class='text-primary' target='_blank'>".htmlspecialchars(basename($_FILES["fileToUpload"]["name"]))."</a>";
    } else {
        $err = "Sorry, there was an error uploading your file.";
    }
}

// Fetch list of files
$files = array_diff(scandir($uploadDir), array('.', '..'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>File Manager | Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
<div class="admin-layout">
  <?php include __DIR__ . '/sidebar.php'; ?>

  <main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-5">
      <div>
        <h1 class="fw-800 h3 mb-1">Asset <span class="text-gradient">Manager</span></h1>
        <p class="text-muted small mb-0">Manage and upload media assets for the storefront.</p>
      </div>
    </div>

    <?php if($msg): ?><div class="alert alert-success small mb-4 py-2"><?php echo $msg; ?></div><?php endif; ?>
    <?php if($err): ?><div class="alert alert-danger small mb-4 py-2"><?php echo $err; ?></div><?php endif; ?>

    <div class="row g-4">
      <div class="col-lg-4">
        <div class="card glass border-0 rounded-4 p-4">
          <h5 class="fw-700 mb-4">Upload New File</h5>
          <form method="POST" enctype="multipart/form-data">
            <div class="mb-4">
              <label class="form-label small fw-600">Select file</label>
              <input type="file" name="fileToUpload" class="form-control" required>
              <small class="text-muted mt-2 d-block" style="font-size:11px;">Supported: JPG, PNG, GIF, PHP, etc.</small>
            </div>
            <button type="submit" name="upload" class="btn btn-primary w-100">
               <i class="bi bi-cloud-upload me-2"></i>START UPLOAD
            </button>
          </form>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="card glass border-0 rounded-4 p-4 h-100">
          <h5 class="fw-700 mb-4">Server Files</h5>
          <div class="table-responsive">
            <table class="table mb-0">
              <thead>
                <tr>
                  <th>Filename</th>
                  <th>Size</th>
                  <th>Type</th>
                  <th class="text-end">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($files as $file): 
                  $ext = pathinfo($file, PATHINFO_EXTENSION);
                  $size = filesize($uploadDir . $file);
                  $icon = match($ext) {
                    'php' => 'filetype-php text-danger',
                    'jpg','png','jpeg','gif' => 'image text-success',
                    default => 'file-earmark-text text-muted'
                  };
                ?>
                <tr>
                  <td><i class="bi bi-<?php echo $icon; ?> me-2"></i> <span class="small"><?php echo $file; ?></span></td>
                  <td><span class="text-muted small"><?php echo round($size / 1024, 1); ?> KB</span></td>
                  <td><span class="badge bg-white bg-opacity-10 text-muted px-2 py-1"><?php echo strtoupper($ext); ?></span></td>
                  <td class="text-end">
                    <a href="../uploads/<?php echo $file; ?>" target="_blank" class="btn btn-sm btn-outline-primary px-2"><i class="bi bi-eye"></i></a>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($files)): ?>
                <tr><td colspan="4" class="text-center py-5 text-muted">No files uploaded yet.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




