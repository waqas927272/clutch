// // ** PRELOADER JS START HERE ** \\

// const image_input = document.querySelector(".image_input,input-1,input-2,input-3,input-4")
//  var uploaded_image = "";

//  image_input.addEventListener("change", function(){
//     const reader = new FileReader();
//     reader.addEventListener("load", () => {
//       uploaded_image = reader.result;
//       document.querySelector(".image_display,display-2,display-3,display-4,display-5").style.backgroundImage = `url(${uploaded_image})`;

//     });
//     reader.readAsDataURL(this.files[0]);
//  })

// //  for second
// // ** PRELOADER JS END HERE ** \\

$(document).ready(function(){
  $('.menu-icon').click(function(){
    $('aside').toggleClass('active');
  });
})

