<h3>Hi {{$mailData['name']}}</h3>
<p>Click the link below to reset your password</p>
<a href="{{route('resetpassword', ['email' => $mailData['email']])}}">Reset Password</a>
<p>Ignore this email if you did not request a password reset</p>