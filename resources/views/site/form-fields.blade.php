@if(session('success'))<div class="alert">@icon('check') {{ session('success') }}</div>@endif
<div class="form-row">
    <div class="field">
        <label for="name">{{ __('Your name') }} *</label>
        <input id="name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">
        @error('name')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="phone">{{ __('Mobile number') }} {{ $withMessage ? '' : '*' }}</label>
        <input id="phone" name="phone" type="tel" inputmode="numeric" value="{{ old('phone') }}" {{ $withMessage ? '' : 'required' }} maxlength="20" autocomplete="tel">
        @error('phone')<div class="error">{{ $message }}</div>@enderror
    </div>
</div>
<div class="form-row">
    <div class="field">
        <label for="district">{{ __('District') }}</label>
        <input id="district" name="district" value="{{ old('district') }}" maxlength="100" list="districts">
        <datalist id="districts">
            @foreach(['Ariyalur','Chengalpattu','Chennai','Coimbatore','Cuddalore','Dharmapuri','Dindigul','Erode','Kallakurichi','Kancheepuram','Kanyakumari','Karur','Krishnagiri','Madurai','Mayiladuthurai','Nagapattinam','Namakkal','Nilgiris','Perambalur','Pudukkottai','Ramanathapuram','Ranipet','Salem','Sivaganga','Tenkasi','Thanjavur','Theni','Thoothukudi','Tiruchirappalli','Tirunelveli','Tirupathur','Tiruppur','Tiruvallur','Tiruvannamalai','Tiruvarur','Vellore','Viluppuram','Virudhunagar'] as $d)<option value="{{ $d }}">@endforeach
        </datalist>
    </div>
    <div class="field">
        <label for="email">{{ __('Email') }} <span class="muted">({{ __('optional') }})</span></label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email">
        @error('email')<div class="error">{{ $message }}</div>@enderror
    </div>
</div>
@if($withMessage)
    <div class="field">
        <label for="message">{{ __('Your message') }} *</label>
        <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
        @error('message')<div class="error">{{ $message }}</div>@enderror
    </div>
@endif
