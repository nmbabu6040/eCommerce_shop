@extends('admin.layouts.app')
@section('title', 'Settings')

@section('content')
    <h3 class="mb-4">Site Settings</h3>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Branding -->
        <div class="card p-4 mb-4">
            <h5>Branding</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tagline</label>
                    <input type="text" name="tagline" class="form-control" value="{{ $settings['tagline'] }}"
                        placeholder="e.g. Style That Speaks For You">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    @if ($settings['header_logo'])
                        <img src="{{ asset('storage/' . $settings['header_logo']) }}" height="40"
                            class="d-block mb-2 bg-dark p-2 rounded">
                    @endif
                    <label class="form-label">Header Logo</label>
                    <input type="file" name="header_logo" class="form-control">
                    <small class="text-muted">Recommended: transparent PNG, ~200x50px</small>
                </div>
                <div class="col-md-4 mb-3">
                    @if ($settings['footer_logo'])
                        <img src="{{ asset('storage/' . $settings['footer_logo']) }}" height="40"
                            class="d-block mb-2 bg-dark p-2 rounded">
                    @endif
                    <label class="form-label">Footer Logo</label>
                    <input type="file" name="footer_logo" class="form-control">
                    <small class="text-muted">Leave empty to reuse header logo</small>
                </div>
                <div class="col-md-4 mb-3">
                    @if ($settings['favicon'])
                        <img src="{{ asset('storage/' . $settings['favicon']) }}" width="32" class="d-block mb-2">
                    @endif
                    <label class="form-label">Site Favicon / Icon</label>
                    <input type="file" name="favicon" class="form-control">
                    <small class="text-muted">Square image, 32x32 or 64x64px</small>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Currency Symbol</label>
                <input type="text" name="currency_symbol" class="form-control" style="max-width: 120px;"
                    value="{{ $settings['currency_symbol'] }}" required>
            </div>
        </div>

        <!-- Author / About -->
        <div class="card p-4 mb-4">
            <h5>Author / About Info</h5>
            <div class="row">
                <div class="col-md-3 mb-3">
                    @if ($settings['author_image'])
                        <img src="{{ asset('storage/' . $settings['author_image']) }}" width="80"
                            class="d-block mb-2 rounded-circle">
                    @endif
                    <label class="form-label">Author Image</label>
                    <input type="file" name="author_image" class="form-control">
                </div>
                <div class="col-md-9 mb-3">
                    <label class="form-label">Author Name</label>
                    <input type="text" name="author_name" class="form-control" value="{{ $settings['author_name'] }}"
                        placeholder="e.g. Founded by John Doe">
                    <label class="form-label mt-3">About Text</label>
                    <textarea name="about_text" class="form-control" rows="3" placeholder="Short story about your shop / brand">{{ $settings['about_text'] }}</textarea>
                </div>
            </div>
        </div>

        <!-- Contact -->
        <div class="card p-4 mb-4">
            <h5>Contact Info</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contact Email</label>
                    <input type="email" name="contact_email" class="form-control"
                        value="{{ $settings['contact_email'] }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contact Phone</label>
                    <input type="text" name="contact_phone" class="form-control"
                        value="{{ $settings['contact_phone'] }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control">{{ $settings['address'] }}</textarea>
            </div>
        </div>

        <!-- Social Links -->
        <div class="card p-4 mb-4">
            <h5>Social Media Links</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="bi bi-facebook"></i> Facebook URL</label>
                    <input type="url" name="facebook_url" class="form-control"
                        value="{{ $settings['facebook_url'] }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="bi bi-instagram"></i> Instagram URL</label>
                    <input type="url" name="instagram_url" class="form-control"
                        value="{{ $settings['instagram_url'] }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="bi bi-twitter-x"></i> Twitter / X URL</label>
                    <input type="url" name="twitter_url" class="form-control"
                        value="{{ $settings['twitter_url'] }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="bi bi-youtube"></i> YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control"
                        value="{{ $settings['youtube_url'] }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="bi bi-linkedin"></i> LinkedIn URL</label>
                    <input type="url" name="linkedin_url" class="form-control"
                        value="{{ $settings['linkedin_url'] }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><i class="bi bi-whatsapp"></i> WhatsApp Number</label>
                    <input type="text" name="whatsapp_number" class="form-control"
                        value="{{ $settings['whatsapp_number'] }}" placeholder="8801xxxxxxxxx">
                </div>
            </div>
        </div>

        <!-- Shipping -->
        <div class="card p-4 mb-4">
            <h5>Shipping</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Default Shipping Cost</label>
                    <input type="number" step="0.01" name="shipping_cost" class="form-control"
                        value="{{ $settings['shipping_cost'] }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Free Shipping Above — optional</label>
                    <input type="number" step="0.01" name="free_shipping_threshold" class="form-control"
                        value="{{ $settings['free_shipping_threshold'] }}" placeholder="Leave empty to disable">
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="card p-4 mb-4">
            <h5>Footer</h5>
            <div class="mb-3">
                <label class="form-label">Footer About Text</label>
                <textarea name="footer_about_text" class="form-control" rows="2"
                    placeholder="Short text shown in footer about section">{{ $settings['footer_about_text'] }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Copyright Text</label>
                <input type="text" name="footer_text" class="form-control" value="{{ $settings['footer_text'] }}">
            </div>
        </div>

        <button class="btn btn-primary btn-lg mb-4">Save Settings</button>
    </form>

    <!-- Footer Menu Links (separate form, managed live) -->
    <div class="card p-4">
        <h5>Footer Menu Links</h5>
        <p class="text-muted small">Add links that will appear grouped by section in the footer (e.g. "Quick Links",
            "Customer Service").</p>

        @foreach ($footerLinks as $group => $links)
            <h6 class="mt-3">{{ $group }}</h6>
            <table class="table table-sm">
                <tbody>
                    @foreach ($links as $link)
                        <tr>
                            <td>{{ $link->title }}</td>
                            <td class="text-muted">{{ $link->url }}</td>
                            <td class="text-end">
                                <form action="{{ route('admin.footer-links.destroy', $link) }}" method="POST"
                                    onsubmit="return confirm('Remove this link?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <form action="{{ route('admin.footer-links.store') }}" method="POST" class="row g-2 mt-3">
            @csrf
            <div class="col-md-3">
                <input type="text" name="group" class="form-control" placeholder="Group (e.g. Quick Links)"
                    required>
            </div>
            <div class="col-md-3">
                <input type="text" name="title" class="form-control" placeholder="Link Title" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="url" class="form-control"
                    placeholder="URL (e.g. /products or https://...)" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Add Link</button>
            </div>
        </form>
    </div>
@endsection
