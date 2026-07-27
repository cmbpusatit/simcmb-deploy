$(function () {
  $('.menu-link').on('click', function (e) {
    e.preventDefault();
    const file = $(this).data('target');
    $('#konten-modul').html('<div class="text-center my-5">Loading…</div>')
                      .load(file);
  });
});
