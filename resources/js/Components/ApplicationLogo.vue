<template>
    <div class="flex items-center gap-2">
        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" class="w-10 h-10">
            <!-- Main folder shape -->
            <rect x="10" y="30" width="80" height="55" rx="5" fill="#3B82F6" />
            <!-- Folder tab -->
            <rect x="10" y="20" width="35" height="15" rx="3" fill="#3B82F6" />
            <!-- Folder tab border/highlight -->
            <rect x="10" y="20" width="35" height="15" rx="3" fill="none" stroke="#1E40AF" stroke-width="1" />
            
            <!-- Files inside folder -->
            <line x1="20" y1="45" x2="65" y2="45" stroke="white" stroke-width="3" stroke-linecap="round" />
            <line x1="20" y1="57" x2="80" y2="57" stroke="white" stroke-width="2" stroke-linecap="round" opacity="0.8" />
            <line x1="20" y1="67" x2="75" y2="67" stroke="white" stroke-width="2" stroke-linecap="round" opacity="0.8" />
            
            <!-- Shine effect -->
            <rect x="10" y="30" width="80" height="8" rx="5" fill="white" opacity="0.15" />
        </svg>
        <div>
            <div class="text-lg font-bold text-blue-600">FileHub</div>
            <div class="text-xs text-gray-500 leading-none">Manager</div>
        </div>
    </div>
</template>

<style scoped>
svg {
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
}
</style>
