<?php
// تعریف username و password مجاز
$valid_username = 'admin';
$valid_password = '1234567890';

// بررسی وضعیت لاگین
session_start();
$error_message = '';

// اگر قبلاً لاگین کرده، برو به صفحه مورد نظر
// if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
//     header('Location: uploader.php'); // مسیر صفحه مورد نظر خود را وارد کنید
//     exit();
// }

// بررسی فرم ارسال شده
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: uploader.php'); // مسیر صفحه مورد نظر خود را وارد کنید
        exit();
    } else {
        $error_message = 'نام کاربری یا رمز عبور اشتباه است.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | G1 Group</title>
  <script src="browser@4"></script>
  <style>
    ::-webkit-scrollbar {
      width: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #113234;
    }
    ::-webkit-scrollbar-thumb {
      background: #318b8f;
      border-radius: 8px;
    }

    /* افکت محو شیشه‌ای */
    .glass-card {
      background: rgba(15, 35, 30, 0.55);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(80, 180, 120, 0.25);
      box-shadow: 0 15px 35px -12px rgba(0, 0, 0, 0.3);
    }

    /* دکمه با انیمیشن ملایم */
    .btn-gradient {
      background: linear-gradient(105deg, #0f5c3e 0%, #2b8c5a 100%);
      transition: all 0.25s ease;
    }
    .btn-gradient:hover {
      background: linear-gradient(105deg, #1a6e4a 0%, #3aa86c 100%);
      transform: translateY(-2px);
      box-shadow: 0 10px 20px -8px rgba(0, 0, 0, 0.4);
    }

    /* باکس پیام خطا */
    .message-error {
      background: rgba(110, 40, 40, 0.9);
      border-right: 5px solid #ff8a7a;
      backdrop-filter: blur(8px);
      color: #ffe2dd;
    }

    /* استایل اینپوت‌ها */
    .input-custom {
      background: rgba(20, 45, 38, 0.7);
      border: 1px solid rgba(80, 180, 120, 0.3);
      transition: all 0.2s;
      color: white;
    }
    .input-custom:focus {
      outline: none;
      border-color: #40bf80;
      background: rgba(20, 45, 38, 0.9);
      box-shadow: 0 0 10px rgba(64, 191, 128, 0.3);
    }
    .input-custom::placeholder {
      color: rgba(255, 255, 255, 0.4);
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

  <!-- محتوای اصلی -->
  <main class="w-full max-w-md px-4 sm:px-6 z-10">
    
    <!-- باکس لاگین -->
    <div class="glass-card rounded-2xl p-6 sm:p-8 transition-all duration-300">
      
      <!-- هدر -->
      <div class="text-center mb-8 font-serif">
        <span class="inline-block text-[#7ae9b0] text-sm font-semibold uppercase tracking-[0.2em] mb-2 bg-white/5 px-3 py-1 rounded-full backdrop-blur-sm">
          panel admin
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight bg-gradient-to-r p-2 from-white to-emerald-200 bg-clip-text text-transparent mt-2">
          Login
        </h1>
      </div>

      <!-- فرم لاگین -->
      <form method="POST" action="">
        <div class="mb-5">
          <label class="block text-[#c0f0da] text-sm font-semibold mb-2 flex items-center gap-2">
            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Username
          </label>
          <input type="text" name="username" required 
                 class="input-custom w-full rounded-xl px-4 py-3 text-sm focus:outline-none transition"
                 placeholder="admin">
        </div>

        <div class="mb-6">
          <label class="block text-[#c0f0da] text-sm font-semibold mb-2 flex items-center gap-2">
            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            Password
          </label>
          <input type="password" name="password" required 
                 class="input-custom w-full rounded-xl px-4 py-3 text-sm focus:outline-none transition"
                 placeholder="1234">
        </div>

        <button type="submit" class="btn-gradient w-full py-3.5 px-4 rounded-xl font-medium text-white shadow-lg shadow-emerald-900/30 flex items-center justify-center gap-2 text-base transition-all active:scale-[0.98]">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
          </svg>
          login
        </button>
      </form>

      <!-- نمایش پیام خطا -->
      <?php if (!empty($error_message)): ?>
        <div class="mt-6 rounded-xl p-4 text-sm font-medium shadow-lg backdrop-blur-md message-error">
          <div class="flex items-start gap-2.5">
            <svg class="h-5 w-5 text-rose-300 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1"><?php echo htmlspecialchars($error_message); ?></div>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </main>

</body>
</html>