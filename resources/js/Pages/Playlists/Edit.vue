<template>
    <MusicLayout>
        <template #title>
            Créer une playlist
        </template>

        <template #action>
            <Link
                :href="route('playlists.index')"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
                Retour
            </Link>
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

                <ul>
                    <li
                        v-for="track in tracks"
                        :key="track.uuid"
                        class="flex items-center mb-2"
                    >
                        <input
                            :id="track.uuid"
                            v-model="form.tracks"
                            type="checkbox"
                            name="tracks"
                            class="mr-3"
                            :value="track.uuid"
                        >
                        <label
                            class="text-gray-700 text-sm font-bold"
                            :for="track.uuid"
                        >
                            {{ track.title }}
                        </label>
                    </li>
                </ul>

                <input
                    type="submit"
                    value="Modifier la playlist"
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
            playlist: Object,
            tracks: Array,
        },
        data() {
            return {
                form: this.$inertia.form({
                    title: this.playlist.title,
                    tracks: this.playlist.tracks.map(track => track.uuid),
                }),
            }
        },
        methods: {
            submit() {
                this.form.put(route('playlists.update', { playlist: this.playlist }));
            }
        }
    }
</script>
