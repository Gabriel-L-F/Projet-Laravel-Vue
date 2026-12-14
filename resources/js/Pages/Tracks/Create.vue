<template>
    <MusicLayout>
        <template #title>
            Créer une musique
        </template>

        <template #action>
            <Link
                :href="route('tracks.index')"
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

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="image">
                        Image
                    </label>
                    <input
                        id="image"
                        class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body"
                        :class="{ 'border-red-500': form.errors.image }"
                        type="file"
                        @input="form.image = $event.target.files[0]"
                    >
                    <div class="text-red-500 text-sm">{{ form.errors.image }}</div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="music">
                        Musique
                    </label>
                    <input
                        id="music"
                        class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body"
                        :class="{ 'border-red-500': form.errors.music }"
                        type="file"
                        @input="form.music = $event.target.files[0]"
                    >
                    <div class="text-red-500 text-sm">{{ form.errors.music }}</div>
                </div>

                <input
                    type="submit"
                    value="Créer la musique"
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
        name: 'Create',
        components: {
            MusicLayout,
        },
        data() {
            return {
                form: this.$inertia.form({
                    title: '',
                    artist: '',
                    image: null,
                    music: null,
                }),
            }
        },
        methods: {
            submit() {
                // this.$inertia.post(route('tracks.store'), this.form);
                this.form.post(route('tracks.store'));
            }
        }
    }
</script>
