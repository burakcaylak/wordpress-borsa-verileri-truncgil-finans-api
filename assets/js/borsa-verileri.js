document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.bv-ticker[data-bv-duplicate=\"true\"] .bv-ticker__inner')
    .forEach(function (inner) {
      // Sadece ilk yüklemede çoğalt; Elementor/önizleme tekrar tetiklese bile hız artmasın
      if (window.bvTickerDuplicated) {
        return;
      }
      window.bvTickerDuplicated = true;
      inner.innerHTML = inner.innerHTML + inner.innerHTML;
    });
});

