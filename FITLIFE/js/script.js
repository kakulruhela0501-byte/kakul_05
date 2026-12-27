
$(function(){
  $('#menuToggle').on('click',function(){
    $('#mainNav').toggleClass('open');
  });

  $('#fitnessForm').on('submit',function(e){
    const phone=$('input[name="phone"]').val().trim();
    const age=Number($('input[name="age"]').val());

    if(!/^[0-9]{10}$/.test(phone)){
      e.preventDefault();
      $('#formMessage').text('Enter a valid 10-digit phone number.');
      return;
    }

    if(age<16||age>100){
      e.preventDefault();
      $('#formMessage').text('Age must be between 16 and 100.');
      return;
    }

    $('#formMessage').text('Validating your registration...');
  });

  $('#contactForm').on('submit',function(e){
    e.preventDefault();
    $('#contactMessage').text('Thank you! Your enquiry has been received.');
    this.reset();
  });

  const date=document.getElementById('consultDate');
  if(date){
    date.min=new Date().toISOString().split('T')[0];
  }
});
