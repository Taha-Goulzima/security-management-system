<?php require_once '../app/Views/layouts/admin_header.php'; ?>

<div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Assign Shift</h2>

    <form action="/emsi-proj/public/admin/assignments/store" method="POST">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Select Agent</label>
            <select name="agent_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300" required>
                <option value="">-- Choose Agent --</option>
                <?php foreach($agents as $agent): ?>
                    <option value="<?= $agent['id'] ?>"><?= htmlspecialchars($agent['full_name']) ?> (Ref: <?= $agent['cin'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Select Site</label>
            <select name="site_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300" required>
                <option value="">-- Choose Site --</option>
                <?php foreach($sites as $site): ?>
                    <option value="<?= $site['id'] ?>"><?= htmlspecialchars($site['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Select Shift</label>
            <select name="shift_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300" required>
                <option value="">-- Choose Shift --</option>
                <?php foreach($shifts as $shift): ?>
                    <option value="<?= $shift['id'] ?>"><?= $shift['name'] ?> (<?= substr($shift['start_time'], 0, 5) ?> - <?= substr($shift['end_time'], 0, 5) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Date</label>
            <input type="date" name="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300" required>
        </div>
        
        <div class="flex items-center justify-end">
            <a href="/emsi-proj/public/admin/assignments" class="text-gray-600 hover:text-gray-800 mr-4">Cancel</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline">
                Assign
            </button>
        </div>
    </form>
</div>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>
