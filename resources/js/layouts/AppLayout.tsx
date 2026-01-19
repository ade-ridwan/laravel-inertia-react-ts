import { PropsWithChildren } from 'react';
import { Head } from '@inertiajs/react';

interface AppLayoutProps {
    title?: string;
}

export default function AppLayout({
    title,
    children,
}: PropsWithChildren<AppLayoutProps>) {
    return (
        <>
            <Head title={title} />
            <div className="min-h-screen bg-gray-100 dark:bg-gray-900">
                <main>{children}</main>
            </div>
        </>
    );
}
