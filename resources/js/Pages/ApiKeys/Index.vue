<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    apiKeys: Array,
});

const createForm = useForm({ name: '' });
const editForm = useForm({ name: '' });
const deleteForm = useForm({});
const editingApiKey = ref(null);

const createApiKey = () => {
    createForm.post(route('api-keys.store'), {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    });
};

const startEditing = (apiKey) => {
    editingApiKey.value = apiKey;
    editForm.name = apiKey.name;
};

const updateApiKey = () => {
    editForm.put(route('api-keys.update', editingApiKey.value.uuid), {
        preserveScroll: true,
        onSuccess: () => (editingApiKey.value = null),
    });
};

const deleteApiKey = (apiKey) => {
    if (window.confirm(`Delete API key "${apiKey.name}"?`)) {
        deleteForm.delete(route('api-keys.destroy', apiKey.uuid), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <AppLayout title="API Keys">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                API Keys
            </h2>
        </template>

        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            <form class="bg-white shadow sm:rounded-lg p-6" @submit.prevent="createApiKey">
                <h3 class="text-lg font-medium text-gray-900">Create an API key</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Use this key in the <code>x-api-key</code> header to retrieve your playlists.
                </p>

                <div class="mt-4">
                    <InputLabel for="api-key-name" value="Name" />
                    <TextInput
                        id="api-key-name"
                        v-model="createForm.name"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <InputError :message="createForm.errors.name" class="mt-2" />
                </div>

                <div class="mt-4 flex justify-end">
                    <PrimaryButton :disabled="createForm.processing">
                        Create
                    </PrimaryButton>
                </div>
            </form>

            <section class="mt-8 bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900">Your API keys</h3>

                <p v-if="apiKeys.length === 0" class="mt-4 text-sm text-gray-600">
                    You have not created any API keys yet.
                </p>

                <ul v-else class="mt-4 divide-y divide-gray-200">
                    <li v-for="apiKey in apiKeys" :key="apiKey.uuid" class="py-5">
                        <form
                            v-if="editingApiKey?.uuid === apiKey.uuid"
                            class="flex flex-col gap-3 sm:flex-row sm:items-end"
                            @submit.prevent="updateApiKey"
                        >
                            <div class="flex-1">
                                <InputLabel :for="`api-key-name-${apiKey.uuid}`" value="Name" />
                                <TextInput
                                    :id="`api-key-name-${apiKey.uuid}`"
                                    v-model="editForm.name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                />
                                <InputError :message="editForm.errors.name" class="mt-2" />
                            </div>
                            <PrimaryButton :disabled="editForm.processing">Save</PrimaryButton>
                            <SecondaryButton type="button" @click="editingApiKey = null">Cancel</SecondaryButton>
                        </form>

                        <div v-else class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <h4 class="font-medium text-gray-900">{{ apiKey.name }}</h4>
                                <code class="mt-1 block break-all text-sm text-gray-600">{{ apiKey.key }}</code>
                                <p class="mt-1 text-xs text-gray-500">
                                    Created {{ new Date(apiKey.created_at).toLocaleDateString() }}
                                </p>
                            </div>
                            <div class="flex shrink-0 gap-3">
                                <SecondaryButton type="button" @click="startEditing(apiKey)">Rename</SecondaryButton>
                                <DangerButton
                                    type="button"
                                    :disabled="deleteForm.processing"
                                    @click="deleteApiKey(apiKey)"
                                >
                                    Delete
                                </DangerButton>
                            </div>
                        </div>
                    </li>
                </ul>
            </section>
        </div>
    </AppLayout>
</template>
