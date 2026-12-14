<template>
    <MusicLayout>
        <template #title>
            Musiques
        </template>

        <template #action>
            <input v-model="search" type="search" name="search" id="search">
            <Link
                :href="route('tracks.create')"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
                Créer une musique
            </Link>
        </template>

        <template #content>
            <div class="grid grid-cols-4 gap-4">
                <Track
                    v-for="track in filteredTracks"
                    :key="track.uuid"
                    :track="track"
                    @play="handlePlay"
                />
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Index',
        props: {
            tracks: Array,
        },
        components: {
            MusicLayout,
            Track,
            Link,
        },
        data() {
            return {
                audio: null,
                currentTrack: null,
                search: '',
            }
        },
        computed: {
            filteredTracks() {
                return this.tracks.filter(track =>
                    track.title.toLowerCase().includes(this.search.toLowerCase())
                    || track.artist.toLowerCase().includes(this.search.toLowerCase())
                );
            }
        },
        methods: {
            handlePlay(track) {
                const link = '/storage/' + track.music;

                if(!this.currentTrack) {
                    this.audio = new Audio(link);
                    this.audio.play();
                } else if(this.currentTrack !== track.uuid) {
                    this.audio.pause();
                    this.audio.src = link;
                    this.audio.play();
                } else if(this.audio.paused) {
                    this.audio.play();
                } else {
                    this.audio.pause();
                }

                this.currentTrack = track.uuid;
            }
        },
        unmounted() {
            if (this.audio) {
                this.audio.pause();
            }
        }
    }
</script>
