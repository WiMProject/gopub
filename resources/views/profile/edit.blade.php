<x-modern-layout>
    <x-slot name="header">
        Profile Settings
    </x-slot>

    <x-slot name="subheader">
        Manage your account information and preferences.
    </x-slot>

    <div class="row">
        <div class="col-12 col-lg-4 mb-4">
            <div class="card">
                <div class="card-body profile-card">
                    <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>

                    <h2 class="profile-name">{{ Auth::user()->name }}</h2>
                    <p class="profile-email">{{ Auth::user()->email }}</p>

                    @if(Auth::user()->role?->name === 'admin')
                        <span class="badge badge-danger">Admin</span>
                    @elseif(Auth::user()->role?->name === 'publisher')
                        <span class="badge badge-success">Publisher</span>
                    @else
                        <span class="badge badge-secondary">User</span>
                    @endif

                    <div class="meta-list">
                        <div class="meta-row">
                            <span>Institution</span>
                            <span>{{ Auth::user()->institution ?? 'Not specified' }}</span>
                        </div>
                        <div class="meta-row">
                            <span>Publications</span>
                            <span>{{ $publicationCount }}</span>
                        </div>
                        <div class="meta-row">
                            <span>Joined</span>
                            <span>{{ Auth::user()->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Update Profile</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" required
                                    class="form-control" placeholder="Enter your name">
                                @error('name')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required
                                    class="form-control" placeholder="Enter your email">
                                @error('email')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group form-group--full">
                                <label for="institution" class="form-label">Institution</label>
                                <input type="text" name="institution" id="institution" value="{{ old('institution', Auth::user()->institution) }}"
                                    class="form-control" placeholder="Enter your institution">
                                @error('institution')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group form-group--full">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea name="bio" id="bio" rows="4"
                                    class="form-control" placeholder="Tell us about yourself">{{ old('bio', Auth::user()->bio) }}</textarea>
                                @error('bio')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <span></span>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title" style="color: var(--danger);">Delete Account</h2>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>Once your account is deleted, all of your publications and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</span>
                    </div>

                    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')

                        <div class="form-group">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" required
                                class="form-control" placeholder="Enter your current password to confirm">
                            @error('password')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash-alt"></i> Delete Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-modern-layout>
