$(function () {
    $(document).scroll(function () {
      var $nav = $(".scrollNavColor");
      $nav.toggleClass('scrolled', $(this).scrollTop() > $nav.height());
    });
  });