function toggleMenu(){
    var nav=document.getElementById('navLinks');
    if(nav){nav.classList.toggle('open');}
}
function confirmDelete(){
    return confirm('Ești sigur că vrei să ștergi această înregistrare?');
}
function openModal(id){
    var modal=document.getElementById(id);
    if(modal){modal.classList.add('open');}
}
function closeModal(id){
    var modal=document.getElementById(id);
    if(modal){modal.classList.remove('open');}
}
function validateContact(){
    var name=document.getElementById('contact_name').value.trim();
    var email=document.getElementById('contact_email').value.trim();
    var message=document.getElementById('contact_message').value.trim();
    if(name.length<2 || email.length<5 || message.length<10){
        alert('Completează numele, emailul și un mesaj de minimum 10 caractere.');
        return false;
    }
    return true;
}
function validateRegister(){
    var pass=document.getElementById('password').value;
    var pass2=document.getElementById('password2').value;
    if(pass.length<6){alert('Parola trebuie să aibă minimum 6 caractere.');return false;}
    if(pass!==pass2){alert('Parolele nu coincid.');return false;}
    return true;
}
function fillToday(fieldId){
    var field=document.getElementById(fieldId);
    if(field){field.value=new Date().toISOString().slice(0,10);}
}
