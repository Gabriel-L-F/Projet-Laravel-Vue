<template>
    <MusicLayout>
        <template #title>
            Modifier la track {{ track.title }}
        </template>

        <template #content>

            <form @submit.prevent="submit">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">
                        Titre
                    </label>
                    <input
                        id="title"
                        v-model="form.title"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        :class="{ 'border-red-500': form.errors.title }"
                        type="text"
                        placeholder="Title"
                        required
                    >
                    <div class="text-red-500 text-sm">{{ form.errors.title }}</div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="artist">
                        Artist
                    </label>
                    <input
                        id="artist"
                        v-model="form.artist"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        :class="{ 'border-red-500': form.errors.artist }"
                        type="text"
                        placeholder="Artiste"
                    >
                    <div class="text-red-500 text-sm">{{ form.errors.artist }}</div>
                </div>

                <input
                    type="submit"
                    value="Modifier la musique"
                    class="text-white font-bold py-2 px-4 rounded"
                    :class="[form.processing ? 'bg-gray-500' : 'bg-blue-500 hover:bg-blue-700']"
                    :disabled="form.processing"
                >
            </form>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Edit',
        components: {
            MusicLayout,
        },
        props: {
            track: Object,
        },
        data() {
            return {
                form: this.$inertia.form({
                    title: this.track.title,
                    artist: this.track.artist,
                })
            }
        },
        methods: {
            submit() {
                this.form.put(route('tracks.update', { track: this.track }));
            }
        }
    }
</script>
