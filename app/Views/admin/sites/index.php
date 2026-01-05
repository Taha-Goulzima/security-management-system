<?php require_once '../app/Views/layouts/admin_header.php'; ?>

<div class="flex justify-between items-center mb-6">
    <h3 class="text-2xl font-semibold text-gray-800">Company Sites</h3>
    <a href="/emsi-proj/public/admin/sites/create" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow transition">
        <i class="fas fa-plus mr-2"></i> Add New Site
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach($sites as $site): ?>
    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition border border-gray-100 overflow-hidden">
        <div class="p-6">
            <div class="flex justify-between items-start">
                <div>
                    <h4 class="text-xl font-bold text-gray-800 mb-1"><?= htmlspecialchars($site['name']) ?></h4>
                    <p class="text-gray-500 text-sm mb-4"><i class="fas fa-map-marker-alt mr-2"></i><?= htmlspecialchars($site['address']) ?></p>
                </div>
                <?php if($site['risk_level'] === 'high'): ?>
                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">High Risk</span>
                <?php elseif($site['risk_level'] === 'medium'): ?>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded">Medium Risk</span>
                <?php else: ?>
                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Low Risk</span>
                <?php endif; ?>
            </div>
            
            <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                <div class="flex -space-x-2">
                    <!-- Dummy Avatars for guards -->
                    <img class="w-8 h-8 rounded-full border-2 border-white" src="https://ui-avatars.com/api/?name=Guard+1&background=random" alt="">
                    <img class="w-8 h-8 rounded-full border-2 border-white" src="https://ui-avatars.com/api/?name=Guard+2&background=random" alt="">
                    <div class="w-8 h-8 rounded-full border-2 border-white bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-500">+3</div>
                </div>
                <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">View Details</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <?php if(empty($sites)): ?>
    <div class="col-span-full text-center py-12 bg-white rounded-lg border border-dashed border-gray-300">
        <i class="fas fa-building text-gray-300 text-4xl mb-4"></i>
        <p class="text-gray-500">No sites added yet.</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>
