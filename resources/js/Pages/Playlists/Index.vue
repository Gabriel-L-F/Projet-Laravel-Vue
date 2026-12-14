<template>
    <MusicLayout>
        <template #title>
            Mes playlists
        </template>

        <template #action>
            <Link
                :href="route('playlists.create')"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
                Créer une playlist
            </Link>
        </template>

        <template #content>
            <div
                v-for="playlist in playlists"
                :key="playlist.uuid"
            >
                {{ playlist.title }} -
                <Link
                    :href="route('playlists.edit', { playlist: playlist })"
                >
                    Modifier
                </Link> -
                <Link
                    :href="route('playlists.destroy', { playlist: playlist })"
                    as="button"
                    method="delete"
                    preserve-scroll
                >
                    Supprimer
                </Link>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Index',
        props: {
            playlists: Array,
        },
        components: {
            MusicLayout,
        },
    }
</script>
