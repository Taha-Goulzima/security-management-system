<?php require_once '../app/Views/layouts/admin_header.php'; ?>

<div class="flex justify-between items-center mb-6">
    <h3 class="text-2xl font-semibold text-gray-800">Shift Assignments</h3>
    <a href="/emsi-proj/public/admin/assignments/create" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow transition">
        <i class="fas fa-plus mr-2"></i> Schedule Shift
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Agent</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Site</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Shift</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($assignments as $assignment): ?>
            <tr>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 whitespace-no-wrap"><?= htmlspecialchars($assignment['date']) ?></p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 whitespace-no-wrap font-medium"><?= htmlspecialchars($assignment['agent_name']) ?></p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 whitespace-no-wrap"><?= htmlspecialchars($assignment['site_name']) ?></p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <span class="text-gray-900 whitespace-no-wrap"><?= htmlspecialchars($assignment['shift_name']) ?></span>
                    <span class="text-gray-500 text-xs block"><?= substr($assignment['start_time'], 0, 5) ?> - <?= substr($assignment['end_time'], 0, 5) ?></span>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <span class="relative inline-block px-3 py-1 font-semibold text-blue-900 leading-tight">
                        <span aria-hidden="true" class="absolute inset-0 bg-blue-200 opacity-50 rounded-full"></span>
                        <span class="relative"><?= ucfirst($assignment['status']) ?></span>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php if(empty($assignments)): ?>
        <div class="p-6 text-center text-gray-500">
            No assignments found. Schedule some shifts.
        </div>
    <?php endif; ?>
</div>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>
