import Authenticated from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';
import { useMemo, useState } from 'react';

type Vehicle = {
    id: number;
    license_plate: string;
    model: string;
    status: 'available' | 'unavailable' | string;
};

type Props = {
    vehicles: Vehicle[];
};

export default function VehicleIndex({ vehicles }: Props) {
    const [query, setQuery] = useState('');
    const { delete: destroy, processing } = useForm();

    const filtered = useMemo(
        () =>
            vehicles.filter((v) =>
                `${v.license_plate} ${v.model}`
                    .toLowerCase()
                    .includes(query.toLowerCase()),
            ),
        [vehicles, query],
    );

    function confirmAndDelete(id: number) {
        if (!confirm('Are you sure you want to delete this vehicle?')) return;

        destroy(route('vehicles.destroy', id), {
            preserveScroll: true,
            preserveState: true,
        });
    }

    return (
        <Authenticated header={<h2>Fleet Inventory</h2>}>
            <Head title="Vehicles" />

            <div className="mx-auto max-w-7xl py-12 sm:px-6 lg:px-8">
                <div className="mb-4 flex items-center justify-between gap-4">
                    <div className="flex items-center gap-3">
                        <input
                            type="search"
                            value={query}
                            onChange={(e) => setQuery(e.target.value)}
                            placeholder="Search by plate or model..."
                            className="rounded border border-gray-300 px-3 py-2 text-sm"
                        />

                        <div className="text-sm text-gray-500">
                            {filtered.length} / {vehicles.length}
                        </div>
                    </div>

                    <div className="flex items-center gap-2">
                        <Link
                            href={route('vehicles.create')}
                            className="rounded bg-blue-600 px-4 py-2 text-white"
                        >
                            + Add New Vehicle
                        </Link>
                    </div>
                </div>

                <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    {filtered.length === 0 ? (
                        <div className="p-6 text-gray-700">
                            No vehicles found.
                        </div>
                    ) : (
                        <table className="w-full text-left">
                            <thead>
                                <tr className="border-b">
                                    <th className="p-4">License Plate</th>
                                    <th className="p-4">Model</th>
                                    <th className="p-4">Status</th>
                                    <th className="p-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {filtered.map((vehicle: Vehicle) => (
                                    <tr
                                        key={vehicle.id}
                                        className="border-b hover:bg-gray-50"
                                    >
                                        <td className="p-4">
                                            {vehicle.license_plate}
                                        </td>
                                        <td className="p-4">{vehicle.model}</td>
                                        <td className="p-4">
                                            <span
                                                className={`rounded px-2 py-1 text-xs ${
                                                    vehicle.status ===
                                                    'available'
                                                        ? 'bg-green-200 text-green-800'
                                                        : 'bg-red-200 text-red-800'
                                                }`}
                                            >
                                                {vehicle.status}
                                            </span>
                                        </td>
                                        <td className="flex items-center gap-4 p-4">
                                            <Link
                                                href={route(
                                                    'vehicles.edit',
                                                    vehicle.id,
                                                )}
                                                className="text-blue-600"
                                            >
                                                Edit
                                            </Link>

                                            <button
                                                onClick={() =>
                                                    confirmAndDelete(vehicle.id)
                                                }
                                                disabled={processing}
                                                className="text-red-600 hover:underline"
                                                type="button"
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    )}
                </div>
            </div>
        </Authenticated>
    );
}
