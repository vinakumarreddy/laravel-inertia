import { Link } from '@inertiajs/react';

export default function Pagination({ links = [] }) {
    if (!Array.isArray(links) || links.length === 0) return null;

    return (
        <nav className="flex justify-center mt-4 space-x-1">
            {links.map((link, index) => (
                <Link
                    key={index}
                    href={link.url ?? '#'}
                    preserveScroll
                    className={`px-3 py-1 border rounded text-sm
                        ${link.active
                            ? 'bg-blue-500 text-white'
                            : 'bg-white text-blue-500 hover:bg-blue-100'}
                        ${!link.url ? 'opacity-50 pointer-events-none' : ''}
                    `}
                    dangerouslySetInnerHTML={{ __html: link.label }}
                />
            ))}
        </nav>
    );
}
