<div class="modal fade" id="profileModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="modal-title">👤 My Profile</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="profile-info">
                    <div class="mb-3 pb-3 border-bottom">
                        <p class="text-muted small mb-1">Full Name</p>
                        <h6 class="mb-0" style="color: #333; font-weight: 600;">{{ auth()->user()->name }}</h6>
                    </div>

                    <div class="mb-3 pb-3 border-bottom">
                        <p class="text-muted small mb-1">Email Address</p>
                        <h6 class="mb-0" style="color: #333; font-weight: 600;">{{ auth()->user()->email }}</h6>
                    </div>

                    <div class="mb-3 pb-3 border-bottom">
                        <p class="text-muted small mb-1">Course</p>
                        <h6 class="mb-0" style="color: #333; font-weight: 600;">
                            {{ auth()->user()->course ?? 'Not specified' }}
                        </h6>
                    </div>

                    <div class="mb-3">
                        <p class="text-muted small mb-1">Age</p>
                        <h6 class="mb-0" style="color: #333; font-weight: 600;">
                            {{ auth()->user()->age ?? 'Not specified' }}
                        </h6>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
