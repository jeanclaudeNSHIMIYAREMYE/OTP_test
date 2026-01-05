let userId = 1; // ID utilisateur connecté (exemple)

function sendOTP() {
    const phone = document.getElementById('phone').value;

    fetch('send_otp.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ phone, user_id: userId })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('msg').innerText = data.message;
        document.getElementById('msg').className = data.success ? 'success' : 'error';

        if (data.success) {
            document.getElementById('step1').style.display = 'none';
            document.getElementById('step2').style.display = 'block';
        }
    });
}

function verifyOTP() {
    const otp = document.getElementById('otp').value;

    fetch('verify_otp.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ otp, user_id: userId })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('msg').innerText = data.message;
        document.getElementById('msg').className = data.success ? 'success' : 'error';
    });
}


