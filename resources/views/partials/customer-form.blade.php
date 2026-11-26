<div class="field"><label for="full_name">Full name</label><input id="full_name" name="full_name" required maxlength="120" value="{{ old('full_name',$customer->full_name ?? '') }}"></div>
<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required maxlength="255" value="{{ old('email',$customer->email ?? '') }}"></div>
<div class="field"><label for="phone">Phone <span class="small">(optional)</span></label><input id="phone" name="phone" type="tel" maxlength="30" value="{{ old('phone',$customer->phone ?? '') }}"></div>
