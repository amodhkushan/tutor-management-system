window.onload=function() {
document.form1.snum.focus();
}

// STAFF NUMBER VALIDATION

function snum_validation() {
    let snumb = document.form1.snum;
    let error = document.getElementById('snumerror');
    error.innerText = "";
    let pattern = /^STF\d{4}$/;

    snumb.classList.remove('is-invalid', 'is-valid');
    error.innerText = "";

    if(snumb.value === "") {
        error.innerText="Required Field";
        error.style.color='red';
        snumb.classList.add('is-invalid');
        return false;
    }

    if(!snumb.value.match(pattern)) {
        error.innerText="Username must be start with STF and 4 digits";
        error.style.color='red';
        snumb.classList.add('is-invalid');
        snumb.focus();
        return false;
    }

    error.innerText="Valid username";
    error.style.color='green';
    snumb.classList.add('is-valid');
    return true;
}

// NAME VALIDATION

function name_validation() {
    let iname = document.form1.name;
    let error = document.getElementById('inameerror');
    error.innerText = "";
    let pattern = /^[a-zA-Z\s]{3,45}$/;

    iname.classList.remove('is-invalid', 'is-valid');
    error.innerText = "";

    if(iname.value === "") {
        error.innerText="Please Enter Name";
        error.style.color='red';
        iname.classList.add('is-invalid');
        return false;
    }

    if(!iname.value.match(pattern)) {
        error.innerText="Name is not valid";
        error.style.color='red';
        iname.classList.add('is-invalid');
        iname.focus();
        return false;
    }

    error.innerText="Valid Name";
    error.style.color='green';
    iname.classList.add('is-valid');
    return true;
}

// ADDRESS VALIDATION

function addr_validation() {
    let iaddr = document.form1.addr;
    let error = document.getElementById('iaddrerror');
    error.innerText = "";
    let pattern = /^.{10,150}$/;

    addr.classList.remove('is-invalid', 'is-valid');
    error.innerText = "";

    if(iaddr.value === "") {
        error.innerText="Required field";
        error.style.color='red';
        addr.classList.add('is-invalid');
        return false;
    }

    if(!iaddr.value.match(pattern)) {
        error.innerText="Enter valid e-mail address";
        error.style.color='red';
        addr.classList.add('is-invalid');
        iaddr.focus();
        return false;
    }

    error.innerText="Valid Email Address";
    error.style.color='green';
    addr.classList.add('is-valid');
    return true;
}

// EMAIL VALIDATION

function email_validation() {
    let iemail = document.form1.email;
    let error = document.getElementById('iemailerror');
    error.innerText = "";
    let pattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

    iemail.classList.remove('is-invalid', 'is-valid');
    error.innerText = "";

    if(iemail.value === "") {
        error.innerText="Required field";
        error.style.color='red';
        iemail.classList.add('is-invalid');
        return false;
    }

    if(!iemail.value.match(pattern)) {
        error.innerText="Enter valid e-mail address";
        error.style.color='red';
        iemail.classList.add('is-invalid');
        iemail.focus();
        return false;
    }

    error.innerText="Valid Email Address";
    error.style.color='green';
    iemail.classList.add('is-valid');
    return true;
}