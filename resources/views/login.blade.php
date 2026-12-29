<x-layout title="Masuk">
    <p class="hint">Masuk untuk melihat katalog koleksi perpustakaan.</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username"
                spellcheck="false" enterkeyhint="next" required autofocus
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p class="error" id="email-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Kata sandi</label>
            <input type="password" id="password" name="password" autocomplete="current-password"
                enterkeyhint="done" required
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <p class="error" id="password-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Masuk</button>
    </form>
</x-layout>
