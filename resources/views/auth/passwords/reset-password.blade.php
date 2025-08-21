@if(session('status'))
    <p style="color:green;">{{ session('status') }}</p>
@endif
@if($errors->any())
    <ul style="color:red;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('password.verifyCode') }}" method="POST">
    @csrf
    <input type="email" name="email" placeholder="أدخل بريدك">
    <input type="text" name="token" placeholder="أدخل الرمز">
    <input type="password" name="password" placeholder="كلمة السر الجديدة">
    <input type="password" name="password_confirmation" placeholder="تأكيد كلمة السر">
    <button type="submit">تغيير كلمة السر</button>
</form>
