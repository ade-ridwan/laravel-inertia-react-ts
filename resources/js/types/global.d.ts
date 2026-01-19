import { PageProps as InertiaPageProps } from '@inertiajs/core';

declare global {
    interface PageProps extends InertiaPageProps {
        auth?: {
            user?: {
                id: number;
                name: string;
                email: string;
            };
        };
        flash?: {
            success?: string;
            error?: string;
        };
    }
}

export {};
