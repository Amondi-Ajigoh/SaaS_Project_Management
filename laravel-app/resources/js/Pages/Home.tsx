import { Link } from '@inertiajs/react';

export default function Home() {
    return (
        <main className="min-h-screen bg-slate-950 text-slate-100">
            <section className="mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-8">
                <nav className="flex items-center justify-between">
                    <Link
                        href="/"
                        className="text-xl font-bold tracking-tight text-white"
                    >
                        Flow<span className="text-indigo-400">Core</span>
                    </Link>

                    <div className="flex items-center gap-3">
                        <a
                            href="/login"
                            className="rounded-lg px-4 py-2 text-sm font-medium text-slate-300 transition hover:text-white"
                        >
                            Sign in
                        </a>

                        <a
                            href="/register"
                            className="rounded-lg bg-indigo-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-400"
                        >
                            Get started
                        </a>
                    </div>
                </nav>

                <div className="flex flex-1 items-center py-20">
                    <div className="max-w-4xl">
                        <div className="mb-6 inline-flex rounded-full border border-indigo-400/20 bg-indigo-400/10 px-4 py-2 text-sm font-medium text-indigo-300">
                            Project management built for modern teams
                        </div>

                        <h1 className="max-w-4xl text-5xl font-bold tracking-tight text-white sm:text-7xl">
                            Plan clearly.
                            <br />
                            Move faster.
                            <br />
                            <span className="text-indigo-400">
                                Deliver together.
                            </span>
                        </h1>

                        <p className="mt-8 max-w-2xl text-lg leading-8 text-slate-400">
                            A complete workspace for projects, tasks, teams,
                            collaboration, and delivery.
                        </p>

                        <div className="mt-10 flex flex-wrap gap-4">
                            <a
                                href="/register"
                                className="rounded-xl bg-indigo-500 px-6 py-3 font-semibold text-white transition hover:bg-indigo-400"
                            >
                                Create your workspace
                            </a>

                            <a
                                href="/login"
                                className="rounded-xl border border-slate-700 px-6 py-3 font-semibold text-slate-200 transition hover:border-slate-500 hover:bg-slate-900"
                            >
                                Sign in
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    );
}
