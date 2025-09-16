<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Family Tree - Household {{ $household->household_number }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $household->address }}{{ $household->zone ? ', Zone ' . $household->zone : '' }}
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('households.show', $household) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Household
                </a>
                @can('households.export')
                <a href="{{ route('households.export-tree', $household) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-download mr-2"></i>Export PDF
                </a>
                @endcan
                <button onclick="refreshTree()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <!-- Family Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users text-2xl text-blue-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Members</dt>
                                    <dd class="text-3xl font-bold text-gray-900">{{ $familySummary['total_members'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-crown text-2xl text-yellow-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Household Head</dt>
                                    <dd class="text-lg font-semibold text-gray-900">{{ $familySummary['head'] ?? 'Not Assigned' }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-child text-2xl text-green-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Children</dt>
                                    <dd class="text-3xl font-bold text-gray-900">{{ $familySummary['children_count'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-tree text-2xl text-purple-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Generations</dt>
                                    <dd class="text-3xl font-bold text-gray-900">{{ $treeData['metadata']['generations'] ?? 1 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tree Visualization Container -->
            <div class="bg-white shadow-xl rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Family Tree Visualization</h3>
                        <div class="flex space-x-2">
                            <button onclick="validateRelationships()" class="text-sm bg-yellow-100 hover:bg-yellow-200 text-yellow-800 px-3 py-1 rounded">
                                <i class="fas fa-check-circle mr-1"></i>Validate Relationships
                            </button>
                            <button onclick="toggleTreeView()" class="text-sm bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-1 rounded">
                                <i class="fas fa-eye mr-1"></i><span id="toggleText">Compact View</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if($treeData['success'] && !empty($treeData['tree']))
                        <!-- Loading indicator -->
                        <div id="treeLoading" class="text-center py-8">
                            <i class="fas fa-spinner fa-spin text-3xl text-gray-400"></i>
                            <p class="text-gray-600 mt-2">Building family tree...</p>
                        </div>

                        <!-- Tree container -->
                        <div id="familyTreeContainer" class="hidden">
                            <div id="familyTree" class="tree-container"></div>
                        </div>

                        <!-- No tree data -->
                        <div id="noTreeData" class="hidden text-center py-12">
                            <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Family Tree Data</h3>
                            <p class="text-gray-600">This household doesn't have enough relationship data to build a family tree.</p>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-exclamation-triangle text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Unable to Build Family Tree</h3>
                            <p class="text-gray-600">{{ $treeData['error'] ?? 'No family data available for this household.' }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Relationship Validation Results -->
            <div id="validationResults" class="bg-white shadow-xl rounded-lg hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Relationship Validation</h3>
                </div>
                <div class="p-6">
                    <div id="validationContent"></div>
                </div>
            </div>

            <!-- Household Members List -->
            <div class="bg-white shadow-xl rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Household Members ({{ count($familySummary['primary_relationships']) }})</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($familySummary['primary_relationships'] as $member)
                            <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition duration-200">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $member['name'] }}</p>
                                        <p class="text-sm text-gray-500">{{ ucfirst(str_replace('_', ' ', $member['relationship'])) }}</p>
                                        <p class="text-xs text-gray-400">Age: {{ $member['age'] ?? 'Unknown' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .tree-container {
            min-height: 400px;
            overflow: auto;
            padding: 20px;
        }

        .person-node {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px;
            margin: 8px;
            min-width: 180px;
            max-width: 200px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .person-node:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            border-color: #3b82f6;
        }

        .person-node.head {
            border-color: #fbbf24;
            background: linear-gradient(135deg, #fef3c7 0%, #ffffff 100%);
        }

        .person-node.spouse {
            border-color: #ec4899;
            background: linear-gradient(135deg, #fce7f3 0%, #ffffff 100%);
        }

        .person-node.child {
            border-color: #10b981;
            background: linear-gradient(135deg, #d1fae5 0%, #ffffff 100%);
        }

        .person-photo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e5e7eb;
            margin: 0 auto 8px;
        }

        .person-photo-placeholder {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            border: 2px solid #e5e7eb;
        }

        .person-name {
            font-weight: 600;
            font-size: 14px;
            text-align: center;
            margin-bottom: 4px;
            color: #1f2937;
        }

        .person-relationship {
            text-align: center;
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 6px;
        }

        .person-details {
            font-size: 10px;
            color: #9ca3af;
            text-align: center;
        }

        .person-badges {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 3px;
            margin-top: 6px;
        }

        .person-badge {
            font-size: 8px;
            padding: 2px 6px;
            border-radius: 10px;
            font-weight: 500;
        }

        .badge-senior { background-color: #fef3c7; color: #92400e; }
        .badge-pwd { background-color: #dbeafe; color: #1e40af; }
        .badge-4ps { background-color: #dcfce7; color: #166534; }
        .badge-voter { background-color: #e0e7ff; color: #3730a3; }
        .badge-primary { background-color: #fdf4ff; color: #86198f; }

        .tree-level {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            margin: 20px 0;
        }

        .tree-couple {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .tree-children {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }

        .tree-connector {
            width: 2px;
            height: 20px;
            background-color: #d1d5db;
            margin: 0 auto;
        }

        .tree-connector-horizontal {
            height: 2px;
            width: 60px;
            background-color: #d1d5db;
            margin: 10px 0;
        }

        .compact-view .person-node {
            min-width: 120px;
            max-width: 140px;
            padding: 8px;
        }

        .compact-view .person-photo,
        .compact-view .person-photo-placeholder {
            width: 35px;
            height: 35px;
        }

        .compact-view .person-name {
            font-size: 12px;
        }

        .compact-view .person-relationship {
            font-size: 10px;
        }

        .compact-view .person-details {
            font-size: 9px;
        }

        .unconnected-group {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px dashed #d1d5db;
        }

        .unconnected-title {
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .unconnected-members {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        let treeData = @json($treeData);
        let currentView = 'expanded';

        document.addEventListener('DOMContentLoaded', function() {
            console.log('Tree data:', treeData);
            console.log('Tree success:', treeData.success);
            console.log('Tree array:', treeData.tree);
            console.log('Tree length:', treeData.tree ? treeData.tree.length : 'undefined');
            
            if (treeData.success && treeData.tree && treeData.tree.length > 0) {
                console.log('Rendering family tree...');
                try {
                    renderFamilyTree();
                    document.getElementById('treeLoading').classList.add('hidden');
                    document.getElementById('familyTreeContainer').classList.remove('hidden');
                    console.log('Family tree rendered successfully');
                } catch (error) {
                    console.error('Error rendering family tree:', error);
                    document.getElementById('treeLoading').classList.add('hidden');
                    document.getElementById('noTreeData').classList.remove('hidden');
                }
            } else {
                console.log('No tree data or tree is empty');
                document.getElementById('treeLoading').classList.add('hidden');
                document.getElementById('noTreeData').classList.remove('hidden');
            }
        });

        function renderFamilyTree() {
            console.log('renderFamilyTree called');
            const container = document.getElementById('familyTree');
            if (!container) {
                console.error('familyTree container not found');
                return;
            }
            
            console.log('Container found, clearing content');
            container.innerHTML = '';

            console.log('Processing', treeData.tree.length, 'tree nodes');
            treeData.tree.forEach((node, index) => {
                console.log('Processing node', index, ':', node.name, 'type:', node.type || 'family unit');
                
                try {
                    if (node.type === 'unconnected_group') {
                        console.log('Rendering unconnected group');
                        renderUnconnectedGroup(container, node);
                    } else {
                        console.log('Rendering family unit');
                        renderFamilyUnit(container, node);
                    }
                    console.log('Node', index, 'rendered successfully');
                } catch (error) {
                    console.error('Error rendering node', index, ':', error);
                }
            });
            
            console.log('Tree rendering completed. Container children:', container.children.length);
        }

        function renderFamilyUnit(container, headNode) {
            const familyDiv = document.createElement('div');
            familyDiv.className = 'family-unit';

            // Render head and spouse
            const parentsDiv = document.createElement('div');
            parentsDiv.className = 'tree-level';

            const coupleDiv = document.createElement('div');
            coupleDiv.className = 'tree-couple';

            // Head
            coupleDiv.appendChild(createPersonElement(headNode, 'head'));

            // Spouse
            if (headNode.spouse) {
                const connectorDiv = document.createElement('div');
                connectorDiv.className = 'tree-connector-horizontal';
                coupleDiv.appendChild(connectorDiv);
                coupleDiv.appendChild(createPersonElement(headNode.spouse, 'spouse'));
            }

            parentsDiv.appendChild(coupleDiv);
            familyDiv.appendChild(parentsDiv);

            // Render children
            if (headNode.children && headNode.children.length > 0) {
                const connectorDiv = document.createElement('div');
                connectorDiv.className = 'tree-connector';
                familyDiv.appendChild(connectorDiv);

                const childrenDiv = document.createElement('div');
                childrenDiv.className = 'tree-children';

                headNode.children.forEach(child => {
                    childrenDiv.appendChild(createPersonElement(child, 'child'));
                });

                familyDiv.appendChild(childrenDiv);
            }

            container.appendChild(familyDiv);
        }

        function renderUnconnectedGroup(container, group) {
            const groupDiv = document.createElement('div');
            groupDiv.className = 'unconnected-group';

            const titleDiv = document.createElement('div');
            titleDiv.className = 'unconnected-title';
            titleDiv.textContent = group.title;
            groupDiv.appendChild(titleDiv);

            const membersDiv = document.createElement('div');
            membersDiv.className = 'unconnected-members';

            group.members.forEach(member => {
                membersDiv.appendChild(createPersonElement(member, 'unconnected'));
            });

            groupDiv.appendChild(membersDiv);
            container.appendChild(groupDiv);
        }

        function createPersonElement(person, type) {
            const personDiv = document.createElement('div');
            personDiv.className = `person-node ${type}`;
            personDiv.onclick = () => window.open(person.profile_url, '_blank');

            // Photo
            if (person.photo_url) {
                const img = document.createElement('img');
                img.src = person.photo_url;
                img.className = 'person-photo';
                img.alt = person.name;
                personDiv.appendChild(img);
            } else {
                const photoPlaceholder = document.createElement('div');
                photoPlaceholder.className = 'person-photo-placeholder';
                photoPlaceholder.innerHTML = '<i class="fas fa-user text-gray-400"></i>';
                personDiv.appendChild(photoPlaceholder);
            }

            // Name
            const nameDiv = document.createElement('div');
            nameDiv.className = 'person-name';
            nameDiv.textContent = person.name;
            personDiv.appendChild(nameDiv);

            // Relationship
            const relationshipDiv = document.createElement('div');
            relationshipDiv.className = 'person-relationship';
            relationshipDiv.textContent = person.relationship_display;
            personDiv.appendChild(relationshipDiv);

            // Details
            const detailsDiv = document.createElement('div');
            detailsDiv.className = 'person-details';
            detailsDiv.innerHTML = `Age: ${person.age || 'Unknown'}<br>Gender: ${person.gender ? person.gender.charAt(0).toUpperCase() + person.gender.slice(1) : 'Unknown'}`;
            personDiv.appendChild(detailsDiv);

            // Badges
            if (person.badges && person.badges.length > 0) {
                const badgesDiv = document.createElement('div');
                badgesDiv.className = 'person-badges';

                person.badges.forEach(badge => {
                    const badgeSpan = document.createElement('span');
                    badgeSpan.className = `person-badge badge-${badge.type}`;
                    badgeSpan.textContent = badge.label;
                    badgesDiv.appendChild(badgeSpan);
                });

                personDiv.appendChild(badgesDiv);
            }

            return personDiv;
        }

        function toggleTreeView() {
            const container = document.getElementById('familyTree');
            const toggleText = document.getElementById('toggleText');

            if (currentView === 'expanded') {
                container.classList.add('compact-view');
                toggleText.textContent = 'Expanded View';
                currentView = 'compact';
            } else {
                container.classList.remove('compact-view');
                toggleText.textContent = 'Compact View';
                currentView = 'expanded';
            }
        }

        function refreshTree() {
            document.getElementById('treeLoading').classList.remove('hidden');
            document.getElementById('familyTreeContainer').classList.add('hidden');
            document.getElementById('validationResults').classList.add('hidden');

            fetch(`{{ route('households.tree-data', $household) }}`)
                .then(response => response.json())
                .then(data => {
                    treeData = data;
                    if (treeData.success && treeData.tree && treeData.tree.length > 0) {
                        renderFamilyTree();
                        document.getElementById('familyTreeContainer').classList.remove('hidden');
                    } else {
                        document.getElementById('noTreeData').classList.remove('hidden');
                    }
                    document.getElementById('treeLoading').classList.add('hidden');
                })
                .catch(error => {
                    console.error('Error refreshing tree:', error);
                    document.getElementById('treeLoading').classList.add('hidden');
                    alert('Error refreshing family tree');
                });
        }

        function validateRelationships() {
            fetch(`{{ route('households.validate-relationships', $household) }}`)
                .then(response => response.json())
                .then(data => {
                    displayValidationResults(data);
                })
                .catch(error => {
                    console.error('Error validating relationships:', error);
                    alert('Error validating relationships');
                });
        }

        function displayValidationResults(data) {
            const resultsDiv = document.getElementById('validationResults');
            const contentDiv = document.getElementById('validationContent');
            
            let html = '';

            if (data.total_issues === 0 && data.total_suggestions === 0) {
                html = `
                    <div class="text-center py-6">
                        <i class="fas fa-check-circle text-4xl text-green-500 mb-3"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">All Relationships Look Good!</h3>
                        <p class="text-gray-600">No issues or suggestions found in the family relationships.</p>
                    </div>
                `;
            } else {
                if (data.issues && data.issues.length > 0) {
                    html += '<div class="mb-6"><h4 class="text-lg font-semibold text-red-700 mb-3">Issues Found</h4>';
                    data.issues.forEach(issue => {
                        html += `
                            <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-3">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-exclamation-circle text-red-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-red-700">${issue.message}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                }

                if (data.suggestions && data.suggestions.length > 0) {
                    html += '<div><h4 class="text-lg font-semibold text-yellow-700 mb-3">Suggestions</h4>';
                    data.suggestions.forEach(suggestion => {
                        html += `
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-3">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-lightbulb text-yellow-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-yellow-700">${suggestion.message}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                }
            }

            contentDiv.innerHTML = html;
            resultsDiv.classList.remove('hidden');
            resultsDiv.scrollIntoView({ behavior: 'smooth' });
        }
    </script>
    @endpush
</x-app-layout>
