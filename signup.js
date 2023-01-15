function clearErrors() {
    errors = document.getElementByClassName("formerror");
    for (let item of errors) {
        item.innerHTML = "";
    }
}

function setErrors(id, error) {
    element = document.getElementById(id);
    element.getElementsByClassName("formerror")[0].innerHTML = error;
}

function validateForm() {
    var returnval = true;
    // clearErrors();

    var fname = document.forms["signupForm"]["fname"].value;
    if (fname == "") {
        setErrors("fname", "*กรุณากรอกชื่อ");
        returnval = false;
    } else if (fname != "") {
        setErrors("fname", "");
        returnval = false;
    }

    var lname = document.forms["signupForm"]["lname"].value;
    if (lname == "") {
        setErrors("lname", "*กรุณากรอกนามสกุล");
        returnval = false;
    } else if (lname != "") {
        setErrors("lname", "");
        returnval = false;
    }

    var address = document.forms["signupForm"]["user_address"].value;
    if (address == "") {
        setErrors("user_address", "*กรุณากรอกที่อยู่");
        returnval = false;
    } else if (address != "") {
        setErrors("user_address", "");
        returnval = false;
    }

    var birth = document.forms["signupForm"]["user_birth"].value;
    if (birth == "") {
        setErrors("user_birth", "*กรุณากรอกวันเกิด");
        returnval = false;
    } else if (birth != "") {
        setErrors("user_birth", "");
        returnval = false;
    }

    var tel = document.forms["signupForm"]["user_tel"].value;
    if (tel == "") {
        setErrors("user_tel", "*กรุณากรอกหมายเลขโทรศัพท์");
        returnval = false;
    } else {
        if (isNaN(tel)) {
            setErrors("user_tel", "*หมายเลขโทรศัพท์ไม่ถูกต้อง");
        } else {
            setErrors("user_tel", "");
        }
        returnval = false;
    }

    var email = document.forms["signupForm"]["user_email"].value;
    var re = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
    var x = re.test(email)
    if (email == "") {
        setErrors("user_email", "*กรุณากรอกอีเมล");
        returnval = false;
    } else {
        if (x) {
            setErrors("user_email", "");
        } else {
            setErrors("user_email", "*รูปแบบอีเมลไม่ถูกต้อง");
        }
        returnval = false;
    }

    var password = document.forms["signupForm"]["password"].value;
    var c_password = document.forms["signupForm"]["c_password"].value;
    if (password == "") {
        setErrors("password", "*กรุณากรอกรหัสผ่าน");
        returnval = false;
    } else if (password.length < 6) {
        setErrors("password", "*รหัสผ่านควรมีความยาวอย่างน้อย 6 ตัวอักษร");
        returnval = false;
    } else if (password.length >= 6) {
        setErrors("password", "");
        if (c_password == "") {
            setErrors("c_password", "*กรุณากรอกรหัสผ่าน");
        } else if (c_password != password) {
            setErrors("c_password", "*รหัสผ่านไม่ตรงกัน");
        } else if (c_password == password) {
            setErrors("c_password", "");
        }
        returnval = false;
    }

    return returnval;

}




