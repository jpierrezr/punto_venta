<template>
    <v-container fluid class="py-0">
        <v-row align="center" no-gutters>
            <v-col cols="auto">{{ title }}</v-col>
            <!-- <v-col class="text-right">
                <v-btn color="success">text</v-btn>
            </v-col> -->
        </v-row>
    </v-container>
</template>

<script>
import { mapState } from "vuex";

export default {
    computed: {
        ...mapState(["title"]),
    },
};
</script>

<style></style>
