
$(function(){
    $('#menuToggle').on('click',function(){
        $('#mainNav').toggleClass('open');
    });

    $('#astroForm').on('submit',function(e){
        const phone=$('input[name="phone"]').val().trim();
        const age=Number($('input[name="age"]').val());
        const selected=$('input[name="interests[]"]:checked').length;

        if(!/^[0-9]{10}$/.test(phone)){
            e.preventDefault();
            $('#formMessage').text('Please enter a valid 10-digit phone number.');
            return;
        }

        if(age<10||age>100){
            e.preventDefault();
            $('#formMessage').text('Age must be between 10 and 100.');
            return;
        }

        if(selected===0){
            e.preventDefault();
            $('#formMessage').text('Please select at least one area of interest.');
            return;
        }

        $('#formMessage').text('Submitting your registration...');
    });

    $('#contactForm').on('submit',function(e){
        e.preventDefault();
        $('#contactMessage').text('Thank you! Your enquiry has been received.');
        this.reset();
    });

    const date=document.getElementById('workshopDate');
    if(date){
        date.min=new Date().toISOString().split('T')[0];
    }
});
