<template>
    <MusicLayout>
        <template #title>Home</template>

        <template #content>
            <div v-if="password === 'antoine'">A afficher</div>
            <input type="text" name="text" id="text" v-model="password">
            {{ password }}
            <br><br>
            <button @click="changePassword">Changer le mot de passe</button>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Test',
        components: {
            MusicLayout,
        },
        data() {
            return {
                password: 'mon mot de passe',
            }
        },
        methods: {
            changePassword() {
                this.password = 'nouveau mot de passe';
            }
        }
    }
</script>
