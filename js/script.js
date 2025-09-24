window.addEventListener("load", function() {
  let delay = preloaderVars.delay || 0;
  setTimeout(() => {
    document.getElementById("preloader").classList.add("hide");
  }, delay);
});
