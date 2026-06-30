<?php
$directories = array_filter(glob('*'), 'is_dir');
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>G1 Group - Yousof</title>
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
  </style>
</head>

<body
  class="bg-[#05141d] bg-gradient-to-r from-[#233e3f] via-[#05141d] to-[#05141d] min-h-screen flex flex-col items-center justify-start relative text-white overflow-x-hidden">

  <!-- نوار بالا -->
  <div
    class="absolute top-4 sm:top-8 rounded-full p-[1px] bg-gradient-to-r from-white/10 via-white/30 to-white/10 opacity-80 z-20">
    <nav
      class="bg-[#1b2230]/70 px-4 sm:px-6 md:px-10 py-2 rounded-full backdrop-blur-md flex flex-wrap justify-center gap-4 sm:gap-6 md:space-x-9 text-gray-400 text-sm sm:text-base md:text-lg">
      <a href="/G1/" class="hover:text-white">Home</a>
      <a href="/G1/Project/" class="hover:text-white">Projects</a>
      <a href="/G1/Member/" class="hover:text-white">Member</a>
      <a href="#" class="hover:text-white">Gallery</a>
    </nav>
  </div>

  <!-- محتوای اصلی -->
  <main class="w-full max-w-3xl px-4 sm:px-6 lg:px-8 pt-28 sm:pt-22 md:pt-30 lg:pt-40">
    <div class="justify-items-center">
      <img src="yousof.png" alt="yousof" class="w-20 h-20 sm:w-27 sm:h-27 -mb-3.5">
      <h1 class="text-xl sm:text-2xl md:text-3xl font-serif font-semibold mt-7">
        Yousof's projects
      </h1>
    </div>

    <?php foreach ($directories as $projectFolder): ?>
      <?php
      // تبدیل نام پوشه به حروف بزرگ برای نمایش
      $projectName = strtoupper($projectFolder);

      // بررسی وجود فایل demo.png در پوشه پروژه
      $demoImagePath = $projectFolder . '/demo.png';
      $hasDemoImage = file_exists($demoImagePath);
      ?>

      <!-- project -->
      <div class="rounded-xl p-[0.5px] mt-8 sm:mt-10 bg-gradient-to-tl from-[#2c3e48] to-[#3e523e] opacity-80">
        <div
          class="rounded-xl backdrop-blur-md flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-12 text-gray-400 text-base sm:text-lg bg-[url('bg2.svg')] bg-cover bg-center px-4 sm:px-6 md:px-10 lg:px-12 py-6 sm:py-1">

          <div class="text-center lg:text-left max-w-md">
            <h4 class="font-semibold text-sm bg-gradient-to-l from-[#bff5a4] to-[#6da095] bg-clip-text text-transparent">
              Project
            </h4>
            <h3 class="text-2xl sm:text-3xl text-white font-serif font-semibold mt-2">
              <?php echo htmlspecialchars($projectName); ?>
            </h3>
            <a href="<?php echo htmlspecialchars($projectFolder); ?>"
              class="inline-flex bg-white text-gray-900 text-sm rounded-xl px-5 py-2 mt-6 font-medium items-center gap-2 shadow-md hover:scale-105 transition">
              View Project →
            </a>
          </div>

          <div class="relative w-56 h-56 sm:w-64 sm:h-64 md:w-72 md:h-72 lg:w-80 lg:h-80">
            <img src="laptop.svg" alt="" class="w-full h-full object-contain absolute top-0 left-0">
            <div class="absolute top-[25%] left-[12%] w-[76%] h-[47%] overflow-hidden rounded-sm">
              <?php if ($hasDemoImage): ?>
                <img src="<?php echo htmlspecialchars($demoImagePath); ?>"
                  alt="Demo for <?php echo htmlspecialchars($projectName); ?>" class="w-full h-full object-cover">
              <?php else: ?>
                <div class="w-full h-full bg-gray-700 flex items-center justify-center text-xs text-gray-400">
                  No demo
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

  </main>
</body>

</html>