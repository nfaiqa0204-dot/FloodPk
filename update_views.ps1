$files = Get-ChildItem "resources\views\*.blade.php"

foreach ($file in $files) {
    $content = Get-Content $file.FullName

    # API Replacements (Already run, but running again is harmless as patterns won't match)
    $content = $content -replace 'api/auth.php\?action=login', '/api/auth/login'
    $content = $content -replace 'api/auth.php\?action=register', '/api/auth/register'
    $content = $content -replace 'api/auth.php\?action=logout', '/api/auth/logout'
    $content = $content -replace 'api/auth.php\?action=forgot_password', '/api/auth/forgot-password'
    $content = $content -replace 'api/auth.php\?action=reset_password', '/api/auth/reset-password'
    
    $content = $content -replace 'api/profile.php\?action=get', '/api/auth/profile'
    
    $content = $content -replace 'api/requests.php\?action=create', '/api/requests/create'
    $content = $content -replace 'api/requests.php\?action=my_requests', '/api/requests/my-requests'
    $content = $content -replace 'api/requests.php\?action=all', '/api/requests/all'
    $content = $content -replace 'api/requests.php\?action=update_status', '/api/requests/update-status'
    $content = $content -replace 'api/requests.php\?action=stats', '/api/requests/stats'
    $content = $content -replace 'api/requests.php\?action=volunteer_stats', '/api/requests/volunteer-stats'
    
    $content = $content -replace 'api/admin.php\?action=pending', '/api/admin/pending'
    $content = $content -replace 'api/admin.php\?action=all_requests', '/api/admin/all_requests'
    $content = $content -replace 'api/admin.php\?action=verify', '/api/admin/verify'
    $content = $content -replace 'api/admin.php\?action=reject', '/api/admin/reject'
    $content = $content -replace 'api/admin.php\?action=set_urgent', '/api/admin/set_urgent'
    $content = $content -replace 'api/admin.php\?action=delete', '/api/admin/delete'
    $content = $content -replace 'api/admin.php\?action=stats', '/api/admin/stats'

    # Navigation Replacements
    $content = $content -replace 'href="index.html"', 'href="/"'
    $content = $content -replace 'href="login.html"', 'href="/login"'
    $content = $content -replace 'href="register.html"', 'href="/register"'
    $content = $content -replace 'href="user-dashboard.html"', 'href="/dashboard"'
    $content = $content -replace 'href="volunteer-dashboard.html"', 'href="/volunteer-dashboard"'
    $content = $content -replace 'href="admin-dashboard.html"', 'href="/admin-dashboard"'
    $content = $content -replace 'href="view-map.html"', 'href="/view-map"'
    $content = $content -replace 'href="report-flood.html"', 'href="/report-flood"'
    $content = $content -replace 'href="edit-profile.html"', 'href="/edit-profile"'
    $content = $content -replace 'href="forgot-password.html"', 'href="/forgot-password"'
    $content = $content -replace 'href="reset-password.html"', 'href="/reset-password"'

    # Redirects in JS (window.location.href = '...')
    $content = $content -replace "window.location.href = 'index.html'", "window.location.href = '/'"
    $content = $content -replace "window.location.href = 'login.html'", "window.location.href = '/login'"
    $content = $content -replace "window.location.href = 'register.html'", "window.location.href = '/register'"
    $content = $content -replace "window.location.href = 'user-dashboard.html'", "window.location.href = '/dashboard'"
    $content = $content -replace "window.location.href = 'volunteer-dashboard.html'", "window.location.href = '/volunteer-dashboard'"
    $content = $content -replace "window.location.href = 'admin-dashboard.html'", "window.location.href = '/admin-dashboard'"

    $content | Set-Content $file.FullName
}
