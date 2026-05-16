<script setup>
import { Head, Link } from "@inertiajs/vue3";
import { ref, onBeforeMount, reactive } from "vue";
import axios from "axios";

const files = reactive({ value: [] });
const parent_id = ref(null);
const showAddFolder = ref(false);
const newFolder = ref("");
const upload = ref(null);
const paths = reactive({
    value: [
        {
            id: null,
            name: "Home",
        },
    ],
});

const refresh = async (id) => {
    const { data } = await axios.get(
        route("list-files", {
            parent_id: id ?? parent_id.value,
        })
    );
    files.value = data;
};

onBeforeMount(refresh);

const onAddClick = () => {
    showAddFolder.value = !showAddFolder.value;
};

const onCancel = () => {
    showAddFolder.value = false;
    newFolder.value = "";
};

const onSaveNewFolder = async () => {
    if (newFolder.value.trim() == "") {
        alert("Folder name cannot be empty");
        return;
    }
    await axios.post("add-folder", {
        name: newFolder.value.trim(),
        parent_id: parent_id.value,
    });
    onCancel();
    refresh();
};

const onNavigate = (file) => {
    if (file.isFile) return;

    parent_id.value = file.id;
    refresh(file.id);
    let last = paths.value;
    last.push({
        id: file.id,
        name: file.name,
    });
    paths.value = last;
};

const onNavigateLink = (file) => {
    parent_id.value = file.id;
    refresh(file.id);
    let temp = [];
    for (const value of paths.value) {
        temp.push(value);
        if (value.id === file.id) break;
    }
    paths.value = temp;
};

const onChangeFile = async (e) => {
    const file = e.target.files[0];

    await axios.post(
        "save-file",
        {
            parent_id: parent_id.value,
            file: file,
        },
        {
            headers: {
                "content-type": "multipart/form-data",
            },
        }
    );

    onCancel();
    refresh();
};

const onAddFileClick = () => {
    if (upload.value) upload.value.click();
};

const onDelete = async (e, file) => {
    e.stopPropagation();

    await axios.post("delete-file", {
        id: file.id,
        filename: file.isFile ? file.name : null,
    });

    onCancel();
    refresh();
};
</script>

<template>
    <div class="p-5 bg-gray-200 h-[100vh]">
        <input ref="upload" type="file" class="hidden" @change="onChangeFile" />

        <div class="flex gap-1 text-[20px] font-semibold">
            <div
                v-if="paths.value.length > 0"
                v-for="pat in paths.value"
                class="hover:underline cursor-pointer"
                @click="() => onNavigateLink(pat)"
            >
                / {{ pat.name }}
            </div>
            <div v-else>/</div>
        </div>

        <div class="mt-4 shadow-lg rounded-lg p-4 bg-white">
            <div class="flex justify-between mt-2 mb-3 items-center gap-8">
                <div v-if="showAddFolder" class="flex gap-2 flex-1">
                    <input class="flex-1" type="text" v-model="newFolder" />
                    <div
                        class="py-2 px-4 cursor-pointer w-fit rounded-lg text-white bg-cyan-600 hover:bg-teal-700"
                        @click="onSaveNewFolder"
                    >
                        Save
                    </div>
                    <div
                        class="py-2 px-4 cursor-pointer w-fit rounded-lg text-white bg-red-600 hover:bg-red-900"
                        @click="onCancel"
                    >
                        Cancel
                    </div>
                </div>
                <div v-else class="flex gap-2 flex-1"></div>
                <div class="flex">
                    <div
                        class="py-2 px-4 cursor-pointer w-fit rounded-lg text-white bg-cyan-600 hover:bg-teal-700"
                        @click="onAddClick"
                    >
                        New Folder
                    </div>
                    <div
                        class="ml-2 py-2 px-4 cursor-pointer w-fit rounded-lg text-white bg-cyan-600 hover:bg-teal-700"
                        @click="onAddFileClick"
                    >
                        New File
                    </div>
                </div>
            </div>

            <div
                v-if="files.value.length > 0"
                v-for="file in files.value"
                :class="`flex items-center mb-2 ${
                    file.isFile ? 'bg-teal-600' : 'bg-gray-600'
                } rounded-md py-2 px-4 text-white ${
                    file.isFile ? 'cursor-not-allowed' : 'cursor-pointer'
                } ${
                    file.isFile ? 'hover:bg-cyan-600' : 'hover:bg-gray-500'
                } justify-between`"
                @click="() => onNavigate(file)"
            >
                <div class="flex">
                    <div>{{ file.isFile ? "File" : "Folder" }} :</div>
                    <div class="ml-2 text-base font-semibold">
                        {{ file.name }}
                    </div>
                </div>
                <div
                    class="p-2 bg-red-600 rounded-md cursor-pointer"
                    @click="(e) => onDelete(e, file)"
                >
                    Delete
                </div>
            </div>
            <div
                v-else
                class="flex items-center justify-center text-[30px] font-bold h-[200px] text-red-600"
            >
                No files found.
            </div>
        </div>
    </div>
</template>
