<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$uploadPaths = [
    'group' => dirname(__DIR__) . '/Project/',
    'yousof' => dirname(__DIR__) . '/Member/yousof/',
    'kourosh' => dirname(__DIR__) . '/Member/kourosh/',
    'amir' => dirname(__DIR__) . '/Member/amir/',
];

$uploadDir = $uploadPaths['group'];
$message = '';
$messageClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedUser = isset($_POST['upload_for']) ? $_POST['upload_for'] : 'group';
    
    if (isset($uploadPaths[$selectedUser])) {
        $uploadDir = $uploadPaths[$selectedUser];
    } else {
        $uploadDir = $uploadPaths['group'];
    }
    
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            $message = "Error: Unable to create upload folder.";
            $messageClass = "error";
        }
    }
    
    if (empty($message) && (!isset($_FILES['uploaded_files']) || $_FILES['uploaded_files']['error'][0] === UPLOAD_ERR_NO_FILE)) {
        $message = "Please select a zip file to upload.";
        $messageClass = "error";
    } 
    elseif (empty($message)) {
        $uploadSuccess = true;
        $files = $_FILES['uploaded_files'];
        
        if (!extension_loaded('zip')) {
            $message = "Error: ZIP extension is not enabled on the server. Please contact the server administrator.";
            $messageClass = "error";
            $uploadSuccess = false;
        } else {
            foreach ($files['tmp_name'] as $index => $tmpName) {
                if (empty($tmpName) || $files['error'][$index] !== UPLOAD_ERR_OK) {
                    $uploadSuccess = false;
                    continue;
                }
                
                $fileName = $files['name'][$index];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                if ($fileExtension !== 'zip') {
                    $message = "Error: Only zip files are allowed.";
                    $messageClass = "error";
                    $uploadSuccess = false;
                    break;
                }
                
                $tempZipPath = $uploadDir . 'temp_' . time() . '_' . basename($fileName);
                
                if (!move_uploaded_file($tmpName, $tempZipPath)) {
                    $uploadSuccess = false;
                    continue;
                }
                
                $zip = new ZipArchive();
                if ($zip->open($tempZipPath) === TRUE) {
                    if ($zip->extractTo($uploadDir)) {
                        $zip->close();
                        if (file_exists($tempZipPath)) {
                            unlink($tempZipPath);
                        }
                    } else {
                        $message = "Error: There was a problem extracting the zip file.";
                        $messageClass = "error";
                        $uploadSuccess = false;
                        $zip->close();
                        if (file_exists($tempZipPath)) {
                            unlink($tempZipPath);
                        }
                        break;
                    }
                } else {
                    $message = "Error: The zip file is not valid.";
                    $messageClass = "error";
                    $uploadSuccess = false;
                    if (file_exists($tempZipPath)) {
                        unlink($tempZipPath);
                    }
                    break;
                }
            }
        }
        
        if ($uploadSuccess) {
            $message = "The project was successfully uploaded and extracted.";
            $messageClass = "success";
        } elseif (empty($message)) {
            $message = "Project upload failed.";
            $messageClass = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>G1 Admin</title>
  <script src="browser@4"></script>
  <style>
    .glass-card {
      background: rgba(15, 35, 30, 0.55);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(80, 180, 120, 0.25);
      box-shadow: 0 15px 35px -12px rgba(0, 0, 0, 0.3);
    }
    .green-glow {
      text-shadow: 0 0 8px rgba(80, 200, 120, 0.3);
    }
    .btn-gradient {
      background: linear-gradient(105deg, #0f5c3e 0%, #2b8c5a 100%);
      transition: all 0.25s ease;
    }
    .btn-gradient:hover {
      background: linear-gradient(105deg, #1a6e4a 0%, #3aa86c 100%);
      transform: translateY(-2px);
      box-shadow: 0 10px 20px -8px rgba(0, 0, 0, 0.4);
    }
    .message-success {
      background: rgba(30, 90, 60, 0.9);
      border-right: 5px solid #5fdd9d;
      backdrop-filter: blur(8px);
      color: #e6f4ea;
    }
    .message-error {
      background: rgba(110, 40, 40, 0.9);
      border-right: 5px solid #ff8a7a;
      backdrop-filter: blur(8px);
      color: #ffe2dd;
    }
    .custom-file-input {
      background: rgba(20, 45, 38, 0.7);
      border-radius: 1rem;
      transition: all 0.2s;
    }
    .custom-file-input:hover {
      background: rgba(30, 65, 52, 0.8);
      border-color: #40bf80;
    }
    .radio-group {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
      margin-bottom: 1.5rem;
      padding: 0.75rem;
      background: rgba(20, 45, 38, 0.4);
      border-radius: 1rem;
    }
    .radio-option {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
      transition: all 0.2s;
    }
    .radio-option:hover {
      color: #7ae9b0;
    }
    .radio-option input[type="radio"] {
      width: 1rem;
      height: 1rem;
      accent-color: #2b8c5a;
      cursor: pointer;
    }
    ::-webkit-scrollbar {
      width: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #102b22;
    }
    ::-webkit-scrollbar-thumb {
      background: #3b9b6e;
      border-radius: 8px;
    }
  </style>
</head>

<body class="bg-[#071a14] min-h-screen flex flex-col items-center justify-center relative text-white overflow-x-auto">

  <div class="absolute top-4 sm:top-8 rounded-full p-[1px] bg-gradient-to-r from-white/10 via-white/30 to-white/10 opacity-60 z-20">
    <nav class="bg-[#1b2230]/70 px-4 sm:px-6 md:px-10 py-2 rounded-full backdrop-blur-md flex flex-wrap justify-center gap-4 opacity-70 sm:gap-6 md:space-x-9 text-gray-400 text-sm sm:text-base md:text-lg">
      <a href="/G1/" class="hover:text-white">Home</a>
      <a href="/G1/Project/" class="hover:text-white">Projects</a>
      <a href="/G1/Member/" class="hover:text-white">Member</a>
      <a href="#" class="hover:text-white">Gallery</a>
    </nav>
  </div>

  <div class="fixed inset-0 w-full h-full bg-gradient-to-br from-[#0a2f24] via-[#06221b] to-[#03100c] -z-10"></div>
  <div class="fixed top-20 left-0 w-96 h-96 bg-emerald-600/10 rounded-full blur-[100px] -z-5"></div>
  <div class="fixed bottom-10 right-0 w-[500px] h-[500px] bg-teal-500/10 rounded-full blur-[120px] -z-5"></div>

  <main class="w-full max-w-2xl px-5 sm:px-6 pt-20 sm:pt-24 pb-16 z-10 mx-auto">
    <div class="text-center mb-9 font-serif">
      <span class="inline-block text-[#7ae9b0] text-sm font-semibold uppercase tracking-[0.2em] mb-2 bg-white/5 px-3 py-1 rounded-full backdrop-blur-sm">panel admin</span>
      <h1 class="text-3xl sm:text-4xl font-bold tracking-tight bg-gradient-to-r p-2 from-white to-emerald-200 bg-clip-text text-transparent mt-2 green-glow">
        Upload Project
      </h1>
    </div>

    <div class="glass-card rounded-2xl p-6 sm:p-8 transition-all duration-300">
      <form id="uploadForm" action="" method="post" enctype="multipart/form-data">
        
        <div class="mb-6">
          <label class="block text-[#c0f0da] text-sm font-semibold mb-2 flex items-center gap-2">
            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Upload project for:
          </label>
          <div class="radio-group">
            <label class="radio-option">
              <input type="radio" name="upload_for" value="group" <?php echo (!isset($_POST['upload_for']) || $_POST['upload_for'] === 'group') ? 'checked' : ''; ?>>
              <span>Group</span>
            </label>
            <label class="radio-option">
              <input type="radio" name="upload_for" value="yousof" <?php echo (isset($_POST['upload_for']) && $_POST['upload_for'] === 'yousof') ? 'checked' : ''; ?>>
              <span>Yousof</span>
            </label>
            <label class="radio-option">
              <input type="radio" name="upload_for" value="kourosh" <?php echo (isset($_POST['upload_for']) && $_POST['upload_for'] === 'kourosh') ? 'checked' : ''; ?>>
              <span>Kourosh</span>
            </label>
            <label class="radio-option">
              <input type="radio" name="upload_for" value="amir" <?php echo (isset($_POST['upload_for']) && $_POST['upload_for'] === 'amir') ? 'checked' : ''; ?>>
              <span>Amir</span>
            </label>
          </div>
        </div>
        
        <div class="mb-6">
          <label class="block text-[#c0f0da] text-sm font-semibold mb-2 flex items-center gap-2">
            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
            </svg>
            Select ZIP file
          </label>
          <div class="mt-1 custom-file-input p-1 border border-emerald-600/40 rounded-2xl bg-white/5">
            <input type="file" id="folderInput" name="uploaded_files[]" accept=".zip" 
                   class="block w-full text-sm text-[#d2efe3] file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-700/70 file:text-white file:cursor-pointer hover:file:bg-emerald-600 transition-all
                          bg-transparent focus:outline-none p-2" 
                   required />
          </div>
          <p class="text-gray-400 text-sm mt-2">• The existence of the file index</p>
          <p class="text-gray-400 text-sm mt-2">• Existence of the image demo.png</p>
        </div>
        
        <button type="submit" class="btn-gradient w-full py-3.5 px-4 rounded-xl font-medium text-white shadow-lg shadow-emerald-900/30 flex items-center justify-center gap-2 text-base transition-all active:scale-[0.98]">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
          </svg>
          Start uploading
        </button>
      </form>
    </div>

    <?php if (!empty($message)): ?>
      <div id="uploadMessage" class="mt-7 rounded-xl p-4 text-sm sm:text-base font-medium shadow-lg backdrop-blur-md transition-all duration-300 <?php echo $messageClass === 'success' ? 'message-success' : 'message-error'; ?>">
        <div class="flex items-start gap-2.5">
          <?php if ($messageClass === 'success'): ?>
            <svg class="h-5 w-5 text-emerald-300 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          <?php else: ?>
            <svg class="h-5 w-5 text-rose-300 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          <?php endif; ?>
          <div class="flex-1"><?php echo htmlspecialchars($message); ?></div>
        </div>
      </div>
    <?php endif; ?>

  </main>

</body>
</html>