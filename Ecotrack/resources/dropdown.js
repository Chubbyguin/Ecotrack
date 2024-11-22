menuOut=false;

$('.dropDownMenu').click(function(){
  if (menuOut){
  		//Menu is visible, so HIDE menu
      $('.menu').animate({
        right: '-30vh'
      },800);
      menuOut = false;
  }else{
  		//Menu is hidden, so SHOW menu
      $('.menu').animate({
        right: 0
      },800);
      menuOut = true;
  }
    
})