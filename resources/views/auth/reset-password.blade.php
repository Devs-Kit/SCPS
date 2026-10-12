@extends('layouts.guest')

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #991b1b 0%, #dc2626 50%, #b91c1c 100%); padding: 1rem; position: relative; overflow: hidden;">
    <div style="position: absolute; top: 0; left: 0; width: 24rem; height: 24rem; background: rgba(245, 158, 11, 0.1); border-radius: 50%; filter: blur(80px); transform: translate(-50%, -50%);"></div>
    <div style="position: absolute; bottom: 0; right: 0; width: 24rem; height: 24rem; background: rgba(16, 185, 129, 0.1); border-radius: 50%; filter: blur(80px); transform: translate(50%, 50%);"></div>

    <div style="width: 100%; max-width: 28rem; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-radius: 1rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); padding: 2rem; border: 1px solid rgba(255, 255, 255, 0.2); position: relative; z-index: 10; animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
        
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #991b1b; margin: 0;">Reset Password</h2>
            <p style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">Enter your new password below.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Email Address</label>
                <input type="email" name="email" value="{{ old('email', request()->email) }}" required autofocus
                    style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';"
                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                @error('email') <p style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">New Password</label>
                <input type="password" name="password" required
                    style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';"
                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                @error('password') <p style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.3s ease; background: white; color: #1f2937; box-sizing: border-box;"
                    onfocus="this.style.borderColor='#f59e0b'; this.style.boxShadow='0 0 0 3px rgba(245, 158, 11, 0.1)'; this.style.transform='translateY(-1px)';"
                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
            </div>

            <button type="submit" style="width: 100%; background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%); color: white; padding: 0.875rem 1.5rem; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.1);"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 15px -3px rgba(220, 38, 38, 0.2)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(220, 38, 38, 0.1)';">
                Reset Password
            </button>
        </form>
    </div>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection