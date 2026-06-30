<?php
$BMI = "";
$height = "";
$weight = "";
$status = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){
  if(empty($_POST["height"]) || empty($_POST["weight"])){
    echo '<script>alert("لطفا فیلدها را پر کنید.");</script>';
    }
    else{
      $height = $_POST['height'] / 100;
      $weight = $_POST['weight'];
      $BMI = round($weight / ($height * $height), 1);

      if($BMI <= 18.5) $status = "کمبود وزن";
      elseif($BMI > 18.5 && $BMI <= 24.5) $status = "وزن سلامت";
      elseif($BMI > 24.5 && $BMI < 30) $status = "اضافه وزن";
      elseif($BMI >= 30) $status = "چاقی";
  }
}
?>


<!DOCTYPE html>
<html lang="fa">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
  <script src="browser@4"></script>
</head>

<body class="bg-blue-950 flex-col content-center justify-items-center min-h-screen text-family">
  <div class="bg-gray-900 border-4 border-blue-800 rounded-2xl hover:border-blue-500 transition-all duration-200">
    <div class="mx-auto flex items-center space-y-4 py-16 px-12 text-gray-500 flex-col">
      <h1 class="text-white text-2xl mb-10">محاسبه BMI، شاخص توده بدنی</h1>
      <form action="" method="post">
        <div class="flex flex-row gap-5 items-center mb-5">
          <p class="text-white">قد ( سانتیمتر )</p>
          <input
            class="p-1.5 text-center bg-blue-300 rounded-lg border-2 border-gray-700 focus:border-blue-900 hover:border-blue-500 transition-all duration-200"
            placeholder="مثال: 170" type="number" name="height" id="height" />
        </div>

        <div class="flex flex-row gap-5 items-center mb-7">
          <p class="text-white">وزن ( کیلوگرم )</p>
          <input
            class="p-1.5 text-center bg-blue-300 rounded-lg border-2 border-gray-700 focus:border-blue-900 hover:border-blue-500 transition-all duration-200"
            placeholder="مثال: 65" type="number" name="weight" id="weight" />
        </div>

        <input
          class="w-full p-2 text-xl bg-gray-50 rounded-full text-gray-900 border-4 border-gray-700 hover:border-blue-500 transition-all duration-200"
          value="محاسبه" type="submit" />
      </form>
      <?php
       if(!empty($BMI)){
          echo '<div class="flex-col mt-7 w-45 h-15 py-10 items-center justify-center whitespace-nowrap rounded-md text-sm relative bg-[length:200%] [background-clip:padding-box,border-box,border-box] [background-origin:border-box] [border:calc(0.08*1rem)_solid_transparent] before:absolute before:bottom-[-20%] before:left-1/2 before:z-[0] before:h-[20%] before:w-[60%] before:-translate-x-1/2 before:animate-rainbow before:bg-[linear-gradient(90deg,hsl(0,100%,63%),hsl(90,100%,63%),hsl(210,100%,63%),hsl(195,100%,63%),hsl(270,100%,63%))] before:[filter:blur(calc(0.8*1rem))] dark:bg-[linear-gradient(#121213,#121213),linear-gradient(#121213_50%,rgba(18,18,19,0.6)_80%,rgba(18,18,19,0)),linear-gradient(90deg,hsl(0,100%,63%),hsl(90,100%,63%),hsl(210,100%,63%),hsl(195,100%,63%),hsl(270,100%,63%))] inline-flex">
        <span class="text-white lg:inline text-2xl">'. $BMI .'</span>
        <span class="text-white lg:inline text-lg">وضعیت: '. $status .'</span>
      </div>';
       }
      ?>
    </div>
  </div>
</body>

</html>