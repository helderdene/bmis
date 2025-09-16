<?php

namespace App\Services;

use App\Models\Household;
use App\Models\Inhabitant;
use App\Models\HouseholdMember;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class HouseholdTreeService
{
    /**
     * Generate a family tree structure for a household.
     *
     * @param Household $household
     * @return array
     */
    public function generateFamilyTree(Household $household): array
    {
        try {
            // Load all active household members with their relationships
            $members = $household->activeMembers()
                ->get()
                ->keyBy('id');

            if ($members->isEmpty()) {
                return [
                    'success' => true,
                    'tree' => [],
                    'metadata' => [
                        'total_members' => 0,
                        'generations' => 0,
                        'family_units' => 0
                    ]
                ];
            }

            // Build the tree structure
            $tree = $this->buildTreeStructure($members, $household);
            
            // Generate metadata
            $metadata = $this->generateTreeMetadata($tree, $members);

            return [
                'success' => true,
                'tree' => $tree,
                'metadata' => $metadata,
                'members' => $this->prepareMemberData($members)
            ];

        } catch (\Exception $e) {
            Log::error('Error generating family tree', [
                'household_id' => $household->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to generate family tree: ' . $e->getMessage(),
                'tree' => [],
                'metadata' => []
            ];
        }
    }

    /**
     * Build the hierarchical tree structure.
     *
     * @param Collection $members
     * @param Household $household
     * @return array
     */
    protected function buildTreeStructure(Collection $members, Household $household): array
    {
        $tree = [];
        $processed = [];

        // Find the head of household as the root
        $head = $members->first(function ($member) {
            return $member->pivot->relationship_to_head === 'head';
        });

        if ($head) {
            $headNode = $this->createPersonNode($head, $household);
            $headNode['level'] = 0;
            $headNode['position'] = 'root';
            
            // Find spouse/partner
            $spouse = $this->findSpouse($members, $head);
            if ($spouse) {
                $headNode['spouse'] = $this->createPersonNode($spouse, $household);
                $headNode['spouse']['level'] = 0;
                $headNode['spouse']['position'] = 'spouse';
                $processed[] = $spouse->id;
            }

            // Find children
            $children = $this->findChildren($members, $head);
            if (!$children->isEmpty()) {
                $headNode['children'] = $this->buildChildrenNodes($children, $members, $household, 1);
                $processed = array_merge($processed, $children->pluck('id')->toArray());
            }

            $tree[] = $headNode;
            $processed[] = $head->id;
        }

        // Handle members not connected to the main family tree
        $unprocessed = $members->filter(function ($member) use ($processed) {
            return !in_array($member->id, $processed);
        });

        if (!$unprocessed->isEmpty()) {
            $tree[] = [
                'type' => 'unconnected_group',
                'title' => 'Other Household Members',
                'members' => $unprocessed->map(function ($member) use ($household) {
                    $node = $this->createPersonNode($member, $household);
                    $node['level'] = 0;
                    $node['position'] = 'unconnected';
                    return $node;
                })->values()->toArray()
            ];
        }

        return $tree;
    }

    /**
     * Build children nodes recursively.
     *
     * @param Collection $children
     * @param Collection $allMembers
     * @param Household $household
     * @param int $level
     * @return array
     */
    protected function buildChildrenNodes(Collection $children, Collection $allMembers, Household $household, int $level): array
    {
        $childNodes = [];

        foreach ($children as $child) {
            $childNode = $this->createPersonNode($child, $household);
            $childNode['level'] = $level;
            $childNode['position'] = 'child';

            // If this child is married and has their own family unit within the household
            $spouse = $this->findSpouse($allMembers, $child);
            if ($spouse) {
                $childNode['spouse'] = $this->createPersonNode($spouse, $household);
                $childNode['spouse']['level'] = $level;
                $childNode['spouse']['position'] = 'child_spouse';
            }

            // Look for grandchildren (this child's children)
            $grandchildren = $this->findChildrenOfPerson($allMembers, $child);
            if (!$grandchildren->isEmpty()) {
                $childNode['children'] = $this->buildChildrenNodes($grandchildren, $allMembers, $household, $level + 1);
            }

            $childNodes[] = $childNode;
        }

        return $childNodes;
    }

    /**
     * Create a person node for the tree.
     *
     * @param Inhabitant $member
     * @param Household $household
     * @return array
     */
    protected function createPersonNode(Inhabitant $member, Household $household): array
    {
        return [
            'id' => $member->id,
            'name' => $member->full_name,
            'first_name' => $member->first_name,
            'last_name' => $member->last_name,
            'relationship' => $member->pivot->relationship_to_head,
            'relationship_display' => $member->pivot->relationship_display,
            'age' => $member->age,
            'birth_date' => $member->birth_date?->format('Y-m-d'),
            'gender' => $member->gender,
            'photo_url' => $member->photo_path ? asset('storage/' . $member->photo_path) : null,
            'status' => $member->status,
            'member_since' => $member->pivot->date_joined ? \Carbon\Carbon::parse($member->pivot->date_joined)->format('Y-m-d') : null,
            'is_head' => $member->pivot->relationship_to_head === 'head',
            'is_primary_residence' => $member->pivot->is_primary_residence,
            'profile_url' => route('inhabitants.show', $member),
            'badges' => $this->generatePersonBadges($member),
            'metadata' => [
                'civil_status' => $member->civil_status,
                'occupation' => $member->occupation,
                'education' => $member->education,
                'is_senior' => $member->is_senior,
                'is_pwd' => $member->is_pwd,
                'is_4ps' => $member->is_4ps,
                'registered_voter' => $member->registered_voter
            ]
        ];
    }

    /**
     * Find spouse or partner of a person.
     *
     * @param Collection $members
     * @param Inhabitant $person
     * @return Inhabitant|null
     */
    protected function findSpouse(Collection $members, Inhabitant $person): ?Inhabitant
    {
        // First try to find by relationship type
        $spouse = $members->first(function ($member) use ($person) {
            return in_array($member->pivot->relationship_to_head, ['spouse', 'partner']) && 
                   $member->id !== $person->id;
        });

        // If no spouse found by relationship, try to infer from civil status and gender
        if (!$spouse && in_array($person->civil_status, ['married', 'live_in'])) {
            $spouse = $members->first(function ($member) use ($person) {
                return $member->id !== $person->id &&
                       in_array($member->civil_status, ['married', 'live_in']) &&
                       $member->gender !== $person->gender &&
                       !in_array($member->pivot->relationship_to_head, ['child', 'stepchild', 'adopted_child', 'foster_child', 'parent', 'grandparent']);
            });
        }

        return $spouse;
    }

    /**
     * Find children of the household head.
     *
     * @param Collection $members
     * @param Inhabitant $parent
     * @return Collection
     */
    protected function findChildren(Collection $members, Inhabitant $parent): Collection
    {
        return $members->filter(function ($member) use ($parent) {
            return in_array($member->pivot->relationship_to_head, [
                'child', 'stepchild', 'adopted_child', 'foster_child'
            ]) && $member->id !== $parent->id;
        })->sortBy('birth_date');
    }

    /**
     * Find children of a specific person (for multi-generational households).
     *
     * @param Collection $members
     * @param Inhabitant $parent
     * @return Collection
     */
    protected function findChildrenOfPerson(Collection $members, Inhabitant $parent): Collection
    {
        // This is complex in a single household structure. 
        // For now, we'll assume children of non-head adults are rare in single households.
        // This could be enhanced with additional relationship tracking.
        return collect();
    }

    /**
     * Generate badges for a person.
     *
     * @param Inhabitant $member
     * @return array
     */
    protected function generatePersonBadges(Inhabitant $member): array
    {
        $badges = [];

        if ($member->is_senior) {
            $badges[] = ['type' => 'senior', 'label' => 'Senior Citizen', 'color' => 'orange'];
        }

        if ($member->is_pwd) {
            $badges[] = ['type' => 'pwd', 'label' => 'PWD', 'color' => 'blue'];
        }

        if ($member->is_4ps) {
            $badges[] = ['type' => '4ps', 'label' => '4Ps', 'color' => 'green'];
        }

        if ($member->registered_voter) {
            $badges[] = ['type' => 'voter', 'label' => 'Voter', 'color' => 'purple'];
        }

        if ($member->pivot->is_primary_residence) {
            $badges[] = ['type' => 'primary', 'label' => 'Primary Residence', 'color' => 'indigo'];
        }

        return $badges;
    }

    /**
     * Generate metadata about the tree.
     *
     * @param array $tree
     * @param Collection $members
     * @return array
     */
    protected function generateTreeMetadata(array $tree, Collection $members): array
    {
        $generations = $this->calculateGenerations($tree);
        $familyUnits = $this->countFamilyUnits($tree);
        
        return [
            'total_members' => $members->count(),
            'adults' => $members->filter(fn($m) => $m->age >= 18)->count(),
            'children' => $members->filter(fn($m) => $m->age < 18)->count(),
            'seniors' => $members->filter(fn($m) => $m->is_senior)->count(),
            'generations' => $generations,
            'family_units' => $familyUnits,
            'has_head' => $members->contains(fn($m) => $m->pivot->relationship_to_head === 'head'),
            'has_spouse' => $members->contains(fn($m) => in_array($m->pivot->relationship_to_head, ['spouse', 'partner'])),
            'relationship_distribution' => $this->getRelationshipDistribution($members)
        ];
    }

    /**
     * Calculate the number of generations in the tree.
     *
     * @param array $tree
     * @return int
     */
    protected function calculateGenerations(array $tree): int
    {
        $maxLevel = 0;
        
        foreach ($tree as $node) {
            if (isset($node['level'])) {
                $maxLevel = max($maxLevel, $node['level']);
            }
            if (isset($node['children'])) {
                $maxLevel = max($maxLevel, $this->getMaxLevelFromChildren($node['children']));
            }
        }
        
        return $maxLevel + 1; // Add 1 because levels are 0-indexed
    }

    /**
     * Get maximum level from children recursively.
     *
     * @param array $children
     * @return int
     */
    protected function getMaxLevelFromChildren(array $children): int
    {
        $maxLevel = 0;
        
        foreach ($children as $child) {
            if (isset($child['level'])) {
                $maxLevel = max($maxLevel, $child['level']);
            }
            if (isset($child['children'])) {
                $maxLevel = max($maxLevel, $this->getMaxLevelFromChildren($child['children']));
            }
        }
        
        return $maxLevel;
    }

    /**
     * Count family units in the household.
     *
     * @param array $tree
     * @return int
     */
    protected function countFamilyUnits(array $tree): int
    {
        $units = 0;
        
        foreach ($tree as $node) {
            if ($node['type'] ?? null === 'unconnected_group') {
                $units += count($node['members']);
            } else {
                $units++; // Main family unit
            }
        }
        
        return max($units, 1); // At least 1 family unit
    }

    /**
     * Get distribution of relationship types.
     *
     * @param Collection $members
     * @return array
     */
    protected function getRelationshipDistribution(Collection $members): array
    {
        return $members->groupBy('pivot.relationship_to_head')
                      ->map(fn($group) => $group->count())
                      ->toArray();
    }

    /**
     * Prepare member data for frontend consumption.
     *
     * @param Collection $members
     * @return array
     */
    protected function prepareMemberData(Collection $members): array
    {
        return $members->map(function ($member) {
            return [
                'id' => $member->id,
                'name' => $member->full_name,
                'relationship' => $member->pivot->relationship_to_head,
                'age' => $member->age,
                'gender' => $member->gender,
                'photo_url' => $member->photo_path ? asset('storage/' . $member->photo_path) : null
            ];
        })->values()->toArray();
    }

    /**
     * Generate a simplified family summary.
     *
     * @param Household $household
     * @return array
     */
    public function generateFamilySummary(Household $household): array
    {
        $members = $household->activeMembers()->get();
        
        $summary = [
            'total_members' => $members->count(),
            'head' => null,
            'spouse' => null,
            'children_count' => 0,
            'adults_count' => 0,
            'seniors_count' => 0,
            'primary_relationships' => []
        ];

        foreach ($members as $member) {
            $relationship = $member->pivot->relationship_to_head;
            
            if ($relationship === 'head') {
                $summary['head'] = $member->full_name;
            } elseif (in_array($relationship, ['spouse', 'partner'])) {
                $summary['spouse'] = $member->full_name;
            } elseif (in_array($relationship, ['child', 'stepchild', 'adopted_child', 'foster_child'])) {
                $summary['children_count']++;
            }

            if ($member->age >= 18) {
                $summary['adults_count']++;
            }

            if ($member->is_senior) {
                $summary['seniors_count']++;
            }

            $summary['primary_relationships'][] = [
                'name' => $member->full_name,
                'relationship' => $relationship,
                'age' => $member->age
            ];
        }

        return $summary;
    }
}
