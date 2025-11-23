@extends('layouts.seller')

@section('title', 'Store Settings')

@section('content')
<h1 class="page-title" style="margin-bottom:30px;">Store Settings</h1>

<div class="settings-layout">
    <div class="settings-nav">
        <a class="settings-nav-item active" onclick="switchTab('general', this)">General</a>
        <a class="settings-nav-item" onclick="switchTab('branding', this)">Branding</a>
        <a class="settings-nav-item" onclick="switchTab('payments', this)">Payments & Shipping</a>
        <a class="settings-nav-item" style="color:#dc2626;" onclick="switchTab('danger', this)">Danger Zone</a>
    </div>

    <div class="settings-content">
        
        <div id="general" class="tab-content active card">
            <div class="form-section-title">Basic Information</div>
            <div class="form-group">
                <label class="label">Shop Name</label>
                <input type="text" class="input" value="Raia's Closet">
            </div>
            <div class="form-group">
                <label class="label">Shop Description / Bio</label>
                <textarea class="textarea" rows="4">Curated vintage fashion and accessories. Sustainable style for everyone.</textarea>
                <div class="helper-text">This will appear on your shop profile.</div>
            </div>
            
            <div class="form-section-title" style="margin-top:30px;">Store Status</div>
            <div class="switch-group">
                <div>
                    <div class="font-bold text-sm">Vacation Mode</div>
                    <div class="text-xs text-muted">Temporarily hide your products from buyers.</div>
                </div>
                <label class="switch">
                    <input type="checkbox" id="vacationToggle">
                    <span class="slider"></span>
                </label>
            </div>
            
            <div style="margin-top:30px; text-align:right;">
                <button class="btn-primary btn-save-settings">Save Changes</button>
            </div>
        </div>

        <div id="branding" class="tab-content card">
             <div class="form-section-title">Shop Visuals</div>
             </div>
        
        <div id="payments" class="tab-content card">
             <div class="form-section-title">Payment Methods</div>
             </div>

        <div id="danger" class="tab-content card" style="border-color:#fee2e2;">
            <div class="form-section-title" style="color:#dc2626;">Danger Zone</div>
            <p class="text-sm text-muted mb-4">Once you delete your shop, there is no going back.</p>
            <button class="btn-sm" id="btnDeleteAccount" style="color:#dc2626; border-color:#dc2626; width:100%;">Delete Shop Account</button>
        </div>
    </div>
</div>

<script>
    // Inline script for tab switching if not in main js
    function switchTab(tabId, element) {
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        document.querySelectorAll('.settings-nav-item').forEach(nav => nav.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
        element.classList.add('active');
    }
</script>
@endsection