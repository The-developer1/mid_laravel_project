@if(session('status'))
    <p style="color:green;">{{ session('status') }}</p>
@endif
<form action="{{ route('password.sendCode') }}" method="POST">
    @csrf
    <input type="email" name="email" placeholder="أدخل بريدك">
    <button type="submit">إرسال الرمز</button>
</form>
