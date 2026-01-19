import AppLayout from '@/layouts/AppLayout';

interface HomeProps {
    appName: string;
}

export default function Home({ appName }: HomeProps) {
    return (
        <AppLayout title="Home WKWK">
            <div className="flex min-h-screen items-center justify-center">
                <div className="text-center">
                    <h1 className="text-4xl font-bold text-gray-900 dark:text-white">
                        Welcome to {appName}
                    </h1>
                    <p className="mt-4 text-lg text-gray-600 dark:text-gray-400">
                        Built with Laravel, Inertia.js, React & TypeScript
                    </p>
                    <div className="mt-8">
                        <span className="inline-flex items-center rounded-full bg-indigo-100 px-4 py-2 text-sm font-medium text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
                            🚀 Ready for development
                        </span>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
