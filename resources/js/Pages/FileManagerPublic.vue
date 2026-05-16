<script setup>
import { ref, onMounted, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const files = ref([]);
const currentParentId = ref(null);
const breadcrumbs = ref([{ id: null, name: 'Home' }]);
const newFolderName = ref('');
const showNewFolderInput = ref(false);
const selectedFile = ref(null);
const isLoading = ref(false);
const viewMode = ref('grid');
const searchQuery = ref('');
const sortBy = ref('name');

const filteredAndSortedFiles = computed(() => {
    let result = files.value;
    if (searchQuery.value) {
        result = result.filter(f => f.name.toLowerCase().includes(searchQuery.value.toLowerCase()));
    }
    result.sort((a, b) => {
        if (sortBy.value === 'type') {
            const aType = a.isFile ? 'file' : 'folder';
            const bType = b.isFile ? 'file' : 'folder';
            return aType.localeCompare(bType);
        }
        return a.name.localeCompare(b.name);
    });
    return result.sort((a, b) => {
        if (a.isFile === b.isFile) return 0;
        return a.isFile ? 1 : -1;
    });
});

const fileTypeIcon = (filename, isFile) => {
    if (!isFile) return '📁';
    const ext = filename.split('.').pop().toLowerCase();
    const iconMap = {
        pdf: '📄', doc: '📝', docx: '📝', txt: '📄',
        jpg: '🖼️', jpeg: '🖼️', png: '🖼️', gif: '🖼️',
        zip: '🗂️', rar: '🗂️', mp3: '🎵', mp4: '🎬',
        xls: '📊', xlsx: '📊',
    };
    return iconMap[ext] || '📎';
};

const fetchFiles = async (parentId = null) => {
    isLoading.value = true;
    try {
        const response = await fetch(`/list-files?parent_id=${parentId || ''}`);
        files.value = await response.json();
    } catch (error) {
        console.error('Error fetching files:', error);
        alert('Error loading files');
    } finally {
        isLoading.value = false;
    }
};

const createFolder = async () => {
    if (!newFolderName.value.trim()) {
        alert('Folder name cannot be empty');
        return;
    }
    try {
        const response = await fetch('/add-folder', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                name: newFolderName.value,
                parent_id: currentParentId.value,
                isFile: 0,
            }),
        });
        if (response.ok) {
            newFolderName.value = '';
            showNewFolderInput.value = false;
            await fetchFiles(currentParentId.value);
        }
    } catch (error) {
        console.error('Error creating folder:', error);
        alert('Error creating folder');
    }
};

const uploadFile = async () => {
    if (!selectedFile.value) {
        alert('Please select a file');
        return;
    }
    const formData = new FormData();
    formData.append('file', selectedFile.value);
    formData.append('parent_id', currentParentId.value);
    formData.append('isFile', 1);
    try {
        const response = await fetch('/save-file', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: formData,
        });
        if (response.ok) {
            selectedFile.value = null;
            document.querySelector('input[type="file"]').value = '';
            await fetchFiles(currentParentId.value);
        }
    } catch (error) {
        console.error('Error uploading file:', error);
        alert('Error uploading file');
    }
};

const openFolder = (folderId, folderName) => {
    currentParentId.value = folderId;
    breadcrumbs.value.push({ id: folderId, name: folderName });
    fetchFiles(folderId);
};

const goToBreadcrumb = (breadcrumb) => {
    const index = breadcrumbs.value.findIndex((b) => b.id === breadcrumb.id);
    breadcrumbs.value = breadcrumbs.value.slice(0, index + 1);
    currentParentId.value = breadcrumb.id;
    fetchFiles(breadcrumb.id);
};

const deleteFile = async (fileId, filename, isFile) => {
    if (!confirm('Are you sure you want to delete this?')) return;
    try {
        const response = await fetch('/delete-file', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                id: fileId,
                filename: isFile ? filename : null,
            }),
        });
        if (response.ok) {
            await fetchFiles(currentParentId.value);
        }
    } catch (error) {
        console.error('Error deleting file:', error);
        alert('Error deleting file');
    }
};

onMounted(() => {
    fetchFiles(currentParentId.value);
});
</script>

<template>
    <Head title="File Manager" />

    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex items-center gap-3">
                    <ApplicationLogo />
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                        File Manager
                    </h1>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Breadcrumb & Counter -->
            <div class="mb-6 flex items-center justify-between">
                <div class="flex items-center gap-2 text-gray-700 font-semibold">
                    <button v-for="(breadcrumb, index) in breadcrumbs" :key="index" @click="goToBreadcrumb(breadcrumb)" class="hover:text-blue-600 transition-colors hover:underline">
                        📍 {{ breadcrumb.name }}
                    </button>
                    <span class="text-sm text-gray-500 ml-auto font-medium">📊 {{ filteredAndSortedFiles.length }} item(s)</span>
                </div>
            </div>

            <!-- Toolbar -->
            <div class="mb-6 bg-white rounded-xl shadow-lg p-4 border border-blue-100">
                <div class="flex flex-col md:flex-row gap-4">
                    <button @click="showNewFolderInput = !showNewFolderInput" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:from-blue-700 hover:to-blue-800 shadow-md hover:shadow-lg transition-all transform hover:scale-105 duration-200">
                        <span>📁</span> New Folder
                    </button>
                    <label class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-green-600 to-green-700 px-5 py-2.5 text-sm font-semibold text-white hover:from-green-700 hover:to-green-800 shadow-md hover:shadow-lg transition-all transform hover:scale-105 duration-200 cursor-pointer">
                        <span>📤</span> Upload File
                        <input type="file" class="hidden" @change="selectedFile = $event.target.files[0]; uploadFile();" />
                    </label>

                    <div class="flex flex-1 gap-3 ml-auto">
                        <input v-model="searchQuery" type="text" placeholder="🔍 Search files..." class="flex-1 min-w-[200px] rounded-lg border-2 border-gray-200 px-4 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition" />

                        <select v-model="sortBy" class="rounded-lg border-2 border-gray-200 px-3 py-2 text-sm font-medium focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition bg-white">
                            <option value="name">📝 Sort: Name</option>
                            <option value="type">🔤 Sort: Type</option>
                        </select>

                        <div class="flex gap-1 bg-gray-100 p-1 rounded-lg">
                            <button @click="viewMode = 'grid'" :class="['px-3 py-2 rounded text-sm font-medium transition-all', viewMode === 'grid' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-800']">⊞ Grid</button>
                            <button @click="viewMode = 'list'" :class="['px-3 py-2 rounded text-sm font-medium transition-all', viewMode === 'list' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-gray-800']">≡ List</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- New Folder Input -->
            <div v-if="showNewFolderInput" class="mb-6 rounded-xl bg-white p-6 shadow-lg border-2 border-blue-300">
                <p class="text-sm font-bold text-gray-700 mb-3 text-lg">✨ Create New Folder</p>
                <div class="flex gap-2">
                    <input v-model="newFolderName" type="text" placeholder="Enter folder name..." class="flex-1 rounded-lg border-2 border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition" @keyup.enter="createFolder" autofocus />
                    <button @click="createFolder" class="rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition shadow-md hover:shadow-lg">✓ Create</button>
                    <button @click="showNewFolderInput = false" class="rounded-lg bg-gray-300 px-6 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-400 transition">✕ Cancel</button>
                </div>
            </div>

            <!-- Grid View -->
            <div v-if="viewMode === 'grid'">
                <div v-if="isLoading" class="text-center py-12">
                    <div class="inline-flex items-center gap-3 text-gray-500">
                        <div class="animate-spin text-5xl">⏳</div>
                        <span class="text-gray-500 font-medium">Loading files...</span>
                    </div>
                </div>
                <div v-else-if="filteredAndSortedFiles.length === 0" class="text-center py-12">
                    <div class="text-6xl mb-4">📭</div>
                    <p class="text-xl text-gray-600 font-semibold mb-2">No files or folders found</p>
                    <p class="text-sm text-gray-400">{{ searchQuery ? 'Try a different search' : 'Create a new folder or upload a file to get started!' }}</p>
                </div>
                <div v-else class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <div v-for="file in filteredAndSortedFiles" :key="file.id" class="group relative rounded-xl bg-white border border-gray-200 hover:border-blue-300 shadow-md hover:shadow-xl transition-all duration-200 overflow-hidden cursor-pointer">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div @click="!file.isFile && openFolder(file.id, file.name)" class="relative p-6 flex flex-col items-center gap-3">
                            <div class="text-6xl group-hover:scale-125 transition-transform duration-200">{{ fileTypeIcon(file.name, file.isFile) }}</div>
                            <div class="text-center flex-1 w-full">
                                <p class="font-semibold text-gray-800 group-hover:text-blue-600 truncate text-sm">{{ file.name }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ file.isFile ? '📄 File' : '📁 Folder' }}</p>
                            </div>
                        </div>
                        <button @click="deleteFile(file.id, file.name, file.isFile)" class="absolute top-2 right-2 rounded-lg bg-red-500 p-2 text-white opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-600 shadow-lg" title="Delete">🗑️</button>
                    </div>
                </div>
            </div>

            <!-- List View -->
            <div v-if="viewMode === 'list'" class="rounded-xl bg-white shadow-lg overflow-hidden border border-gray-200">
                <div v-if="isLoading" class="p-12 text-center">
                    <div class="inline-flex items-center gap-3 text-gray-500">
                        <div class="animate-spin text-2xl">⏳</div>
                        <span class="font-medium">Loading files...</span>
                    </div>
                </div>
                <div v-else-if="filteredAndSortedFiles.length === 0" class="p-12 text-center">
                    <div class="text-5xl mb-4">📭</div>
                    <p class="text-lg text-gray-600 font-semibold mb-2">No files or folders found</p>
                    <p class="text-sm text-gray-400">{{ searchQuery ? 'Try a different search' : 'Create a new folder or upload a file to get started!' }}</p>
                </div>
                <div v-else class="divide-y divide-gray-200">
                    <div v-for="file in filteredAndSortedFiles" :key="file.id" class="flex items-center justify-between p-5 hover:bg-blue-50 transition-colors group">
                        <div class="flex items-center gap-4 flex-1 cursor-pointer" @click="!file.isFile && openFolder(file.id, file.name)">
                            <span class="text-4xl group-hover:scale-110 transition-transform">{{ fileTypeIcon(file.name, file.isFile) }}</span>
                            <div class="flex-1 min-w-0">
                                <p :class="['font-semibold text-lg truncate', !file.isFile && 'text-blue-600 group-hover:text-blue-700']">{{ file.name }}</p>
                                <p class="text-sm text-gray-500">{{ file.isFile ? '📄 File' : '📁 Folder' }}</p>
                            </div>
                        </div>
                        <button @click="deleteFile(file.id, file.name, file.isFile)" class="ml-4 rounded-lg bg-red-100 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-200 opacity-0 group-hover:opacity-100 transition-all shadow-sm">🗑️ Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
* {
    transition: all 0.3s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-in {
    animation: fadeIn 0.3s ease-in-out;
}

::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
}

::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
