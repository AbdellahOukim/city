(function(){
  const preloader = document.getElementById('sitePreloader');
  const startedAt = Date.now();
  const minimumVisibleMs = 450;

  function hidePreloader(){
    if(!preloader) return;
    const elapsed = Date.now() - startedAt;
    const delay = Math.max(0, minimumVisibleMs - elapsed);

    window.setTimeout(() => {
      preloader.classList.add('is-hidden');
      document.body.classList.remove('is-loading');
      window.setTimeout(() => {
        preloader.remove();
      }, 650);
    }, delay);
  }

  if(document.readyState === 'complete'){
    hidePreloader();
  } else {
    window.addEventListener('load', hidePreloader, { once:true });
  }
})();
