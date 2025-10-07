<div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input name="email" type="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Password @if(isset($user)) <small>(leave blank to keep)</small> @endif</label>
    <input name="password" type="password" class="form-control" @if(!isset($user)) required @endif>
</div>

<div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input name="password_confirmation" type="password" class="form-control" @if(!isset($user)) required @endif>
</div>