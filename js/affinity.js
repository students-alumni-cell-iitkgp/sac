$(".card__face--back").on("click", function () {
  var id = $(this).data("div");
  var heading = document.querySelectorAll(".heading")[id];
  document.querySelector(".modal-title").innerHTML = heading.innerHTML;
  var div1content = document.querySelectorAll(".text_align")[id];
  var div2content = document.querySelector(".modal-body");
  div2content.innerHTML = div1content.innerHTML;
});
