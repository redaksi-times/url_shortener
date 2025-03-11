import { useState } from "react";
import { useForm, Head } from "@inertiajs/react";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";

export default function Dashboard({ urls }) {
    const { data, setData, post, processing, errors } = useForm({
        original_url: "",
    });

    const submit = (e) => {
        e.preventDefault();
        post(route("short_urls.store"));
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Short Url
                </h2>
            }
        >
            <Head title="Short Url" />
            <div className="max-w-xl mx-auto p-4">
                <h1 className="text-2xl font-bold mb-4">URL Shortener</h1>
                <form onSubmit={submit} className="mb-4">
                    <input
                        type="url"
                        value={data.original_url}
                        onChange={(e) =>
                            setData("original_url", e.target.value)
                        }
                        className="border p-2 w-full rounded-lg"
                        placeholder="Masukkan URL"
                        required
                    />
                    {errors.original_url && (
                        <p className="text-red-500">{errors.original_url}</p>
                    )}
                    <button
                        type="submit"
                        className="mt-2 bg-blue-500 text-white px-4 py-2 rounded-lg"
                        disabled={processing}
                    >
                        {processing ? "Memproses..." : "Perpendek URL"}
                    </button>
                </form>
                <h2 className="text-xl font-bold mb-2">Daftar URL</h2>
                <ul className="list-none p-o">
                    {urls.map((url) => (
                        <li key={url.id} className="border p-2 mb-2  bg-white rounded-2xl shadow-md">
                            <a
                                href={`/s/${url.short_code}`}
                                className="text-blue-500"
                                target="_blank"
                            >
                                {window.location.origin}/s/{url.short_code}
                            </a>
                            <p className="text-sm text-gray-600">
                                {url.original_url}
                            </p>
                        </li>
                    ))}
                </ul>
            </div>
        </AuthenticatedLayout>
    );
}
