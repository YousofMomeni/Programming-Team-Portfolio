    const images = ["yousof.png", "kourosh.png", "amir.png"];
    let currentIndex = 0;
    
    window.onload = function() {
      const imageElement = document.getElementById("dynamicImage");
      setInterval(() => {
        currentIndex = (currentIndex + 1) % images.length;
        imageElement.src = images[currentIndex];
      }, 3000);
    };