<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rune_build_model extends CI_Model
{
    public function save_parsed_data($sourceName, $htmlContent, $parsedBuilds)
    {
        $this->db->trans_start();

        $this->db->insert('raw_scraped_documents', array(
            'source_name' => $sourceName,
            'html_content' => $htmlContent,
            'parsed_json' => json_encode($parsedBuilds, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'parse_status' => 'parsed'
        ));

        $sourceDocumentId = $this->db->insert_id();

        foreach ($parsedBuilds as $build) {
            $this->db->insert('rune_builds', array(
                'champion_name' => isset($build['champion']) ? $build['champion'] : null,
                'section_title' => isset($build['section_title']) ? $build['section_title'] : null,
                'section_subtitle' => isset($build['section_subtitle']) ? $build['section_subtitle'] : null,
                'win_rate' => isset($build['win_rate']) ? $build['win_rate'] : null,
                'matches_count' => isset($build['matches']) ? $build['matches'] : null,
                'build_type' => isset($build['build_type']) ? $build['build_type'] : null,
                'source_document_id' => $sourceDocumentId
            ));

            $buildId = $this->db->insert_id();

            $this->save_tree($buildId, $build, 'primary_tree', 'primary');
            $this->save_tree($buildId, $build, 'secondary_tree', 'secondary');
            $this->save_stat_shards($buildId, $build);
        }

        $this->db->trans_complete();

        return array(
            'status' => $this->db->trans_status(),
            'source_document_id' => $sourceDocumentId
        );
    }

    protected function save_tree($buildId, $build, $treeKey, $treeRole)
    {
        if (empty($build[$treeKey])) {
            return;
        }

        $tree = $build[$treeKey];

        $this->db->insert('rune_trees', array(
            'build_id' => $buildId,
            'tree_role' => $treeRole,
            'tree_name' => isset($tree['name']) ? $tree['name'] : null,
            'tree_icon' => isset($tree['icon']) ? $tree['icon'] : null
        ));

        $treeId = $this->db->insert_id();

        if (empty($tree['rows'])) {
            return;
        }

        foreach ($tree['rows'] as $index => $row) {
            $selected = isset($row['selected']) ? $row['selected'] : null;

            $this->db->insert('rune_rows', array(
                'tree_id' => $treeId,
                'row_order' => $index + 1,
                'row_type' => isset($row['type']) ? $row['type'] : null,
                'selected_rune_name' => !empty($selected['name']) ? $selected['name'] : null,
                'selected_rune_icon' => !empty($selected['icon']) ? $selected['icon'] : null
            ));

            $rowId = $this->db->insert_id();

            if (!empty($row['options'])) {
                foreach ($row['options'] as $option) {
                    $this->db->insert('rune_options', array(
                        'row_id' => $rowId,
                        'rune_name' => isset($option['name']) ? $option['name'] : null,
                        'rune_icon' => isset($option['icon']) ? $option['icon'] : null,
                        'is_active' => !empty($option['active']) ? 1 : 0
                    ));
                }
            }
        }
    }

    protected function save_stat_shards($buildId, $build)
    {
        if (empty($build['stat_shards'])) {
            return;
        }

        foreach ($build['stat_shards'] as $slot) {
            $selected = isset($slot['selected']) ? $slot['selected'] : null;

            $this->db->insert('stat_shard_slots', array(
                'build_id' => $buildId,
                'slot_order' => isset($slot['slot']) ? $slot['slot'] : null,
                'selected_shard_name' => !empty($selected['name']) ? $selected['name'] : null,
                'selected_shard_icon' => !empty($selected['icon']) ? $selected['icon'] : null
            ));

            $slotId = $this->db->insert_id();

            if (!empty($slot['options'])) {
                foreach ($slot['options'] as $option) {
                    $this->db->insert('stat_shard_options', array(
                        'slot_id' => $slotId,
                        'shard_name' => isset($option['name']) ? $option['name'] : null,
                        'shard_icon' => isset($option['icon']) ? $option['icon'] : null,
                        'is_active' => !empty($option['active']) ? 1 : 0
                    ));
                }
            }
        }
    }

    public function get_all_builds()
    {
        return $this->db->get('rune_builds')->result_array();
    }

    public function get_build_detail($buildId)
    {
        $build = $this->db->get_where('rune_builds', array('id' => $buildId))->row_array();

        if (!$build) {
            return null;
        }

        $trees = $this->db->get_where('rune_trees', array('build_id' => $buildId))->result_array();
        $build['trees'] = $trees;

        $build['stat_shards'] = $this->db->get_where('stat_shard_slots', array('build_id' => $buildId))->result_array();

        return $build;
    }
}
