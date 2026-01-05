<?php require_once '../app/Views/layouts/admin_header.php'; ?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stat Card 1 -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Agents</p>
                <p class="text-2xl font-bold text-gray-800"><?= $total_agents ?></p>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                <i class="fas fa-building text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Active Sites</p>
                <p class="text-2xl font-bold text-gray-800"><?= $active_sites ?></p>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
                <i class="fas fa-calendar-day text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Today's Shifts</p>
                <p class="text-2xl font-bold text-gray-800"><?= $today_shifts ?></p>
            </div>
        </div>
    </div>

    <!-- Stat Card 4 -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-500 mr-4">
                <i class="fas fa-exclamation-circle text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Pending Assignments</p>
                <p class="text-2xl font-bold text-gray-800"><?= $pending_assignments ?></p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
    </div>
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="py-3 px-4 bg-gray-50 font-medium text-gray-500 text-sm border-b">Agent</th>
                        <th class="py-3 px-4 bg-gray-50 font-medium text-gray-500 text-sm border-b">Action</th>
                        <th class="py-3 px-4 bg-gray-50 font-medium text-gray-500 text-sm border-b">Time</th>
                        <th class="py-3 px-4 bg-gray-50 font-medium text-gray-500 text-sm border-b">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 border-b">Ahmed Alami</td>
                        <td class="py-3 px-4 border-b">Checked In - Site A</td>
                        <td class="py-3 px-4 border-b text-gray-500">2 mins ago</td>
                        <td class="py-3 px-4 border-b"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Success</span></td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 border-b">Karim Bennani</td>
                        <td class="py-3 px-4 border-b">Checked Out - Site B</td>
                        <td class="py-3 px-4 border-b text-gray-500">1 hour ago</td>
                        <td class="py-3 px-4 border-b"><span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs">Completed</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>
