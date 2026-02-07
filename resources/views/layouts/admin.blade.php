<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin Portfolio</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        {{-- Sidebar --}}
        <aside class="w-64 min-h-screen bg-white border-r border-gray-200 fixed left-0 top-0">
            <div class="p-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white font-bold">
                        P
                    </div>
                    <span class="font-bold text-lg">Admin Panel</span>
                </a>
            </div>
            
            <nav class="px-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 text-primary-600' : 'hover:bg-gray-100' }} transition-colors">
                    <i class="fas fa-home w-5"></i>
                    Dashboard
                </a>
                
                <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.projects.*') ? 'bg-primary-50 text-primary-600' : 'hover:bg-gray-100' }} transition-colors">
                    <i class="fas fa-folder w-5"></i>
                    Projects
                </a>
                
                <a href="{{ route('admin.skills.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.skills.*') ? 'bg-primary-50 text-primary-600' : 'hover:bg-gray-100' }} transition-colors">
                    <i class="fas fa-code w-5"></i>
                    Skills
                </a>
                
                <a href="{{ route('admin.experiences.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.experiences.*') ? 'bg-primary-50 text-primary-600' : 'hover:bg-gray-100' }} transition-colors">
                    <i class="fas fa-briefcase w-5"></i>
                    Experience
                </a>
                
                <a href="{{ route('admin.certificates.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.certificates.*') ? 'bg-primary-50 text-primary-600' : 'hover:bg-gray-100' }} transition-colors">
                    <i class="fas fa-certificate w-5"></i>
                    Certificates
                </a>
                
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.profile.*') ? 'bg-primary-50 text-primary-600' : 'hover:bg-gray-100' }} transition-colors">
                    <i class="fas fa-user w-5"></i>
                    Profile
                </a>
                
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.contacts.*') ? 'bg-primary-50 text-primary-600' : 'hover:bg-gray-100' }} transition-colors">
                    <i class="fas fa-envelope w-5"></i>
                    Messages
                    @php $unread = \App\Models\Contact::unread()->count(); @endphp
                    @if($unread > 0)
                    <span class="ml-auto px-2 py-0.5 bg-red-500 text-white text-xs rounded-full">{{ $unread }}</span>
                    @endif
                </a>
                
                <hr class="my-4 border-gray-200">
                
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 transition-colors">
                    <i class="fas fa-external-link-alt w-5"></i>
                    View Site
                </a>
            </nav>
        </aside>
        
        {{-- Main Content --}}
        <main class="flex-1 ml-64 p-8">
            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
            @endif
            
            @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl flex items-center gap-3">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
            @endif
            
            @yield('content')
        </main>
    </div>
</body>
</html>
