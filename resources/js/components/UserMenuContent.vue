<script setup lang="ts">
import {
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
} from '@/components/ui/dropdown-menu';
import { logout } from '@/routes'; // <-- Ini sudah benar, hanya import 'logout'
import { Link, router } from '@inertiajs/vue3';
import { LogOut, Settings } from 'lucide-vue-next'; // (Biarkan import Settings)
</script>

<template>
    <DropdownMenuLabel>Akun Saya</DropdownMenuLabel>
    <DropdownMenuSeparator />
    <DropdownMenuGroup>
        <DropdownMenuItem as-child>
            <Link href="/my-account">
                <Settings class="mr-2 h-4 w-4" />
                <span>Akun Saya</span>
            </Link>
        </DropdownMenuItem>
    </DropdownMenuGroup>
    <DropdownMenuSeparator />
    <DropdownMenuItem as-child>
        <button type="button" class="w-full" @click="router.post(logout())">
            <LogOut class="mr-2 h-4 w-4" />
            <span>Keluar</span>
        </button>
    </DropdownMenuItem>
</template>
