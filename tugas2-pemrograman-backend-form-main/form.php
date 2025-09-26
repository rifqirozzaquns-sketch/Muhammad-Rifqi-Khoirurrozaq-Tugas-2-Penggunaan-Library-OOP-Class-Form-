<?php
class Form {
    var $fields = array();
    var $action;
    var $submit = '';

    function __construct($action, $submit) {
        $this->action = $action;
        $this->submit = $submit;
    }

    function display_form() {
        echo '<form action="' . $this->action . '" method="post">';
        echo '<table>';

        for ($i = 0; $i < count($this->fields); $i++) {
            $field = $this->fields[$i];

            echo '<tr>';

            switch ($field['type']) {
                case 'text':
                    echo '<td><label for="' . $field['id'] . '">' . $field['label'] . '</label></td>';
                    echo '<td><input type="text" name="' . $field['name'] . '" id="' . $field['id'] . '"' . ($field['required'] ? ' required' : '') . '></td>';
                    break;
                case 'password':
                    echo '<td><label for="' . $field['id'] . '">' . $field['label'] . '</label></td>';
                    echo '<td><input type="password" name="' . $field['name'] . '" id="' . $field['id'] . '"' . ($field['required'] ? ' required' : '') . '></td>';
                    break;
                case 'radio':
                    echo '<td>' . $field['label'] . '</td>';
                    echo '<td>';

                    for ($j = 0; $j < count($field['entry_ids']); $j++) {
                        echo '<input type="radio" name="' . $field['name'] . '" id="' . $field['entry_ids'][$j] . '" value="' . $field['entry_values'][$j] . '"' . ($field['required'] ? ' required' : '') . ($j == 0 ? ' checked' : '') . '>';
                        echo '<label for="' . $field['entry_ids'][$j] . '">' . $field['entry_labels'][$j] . '</label><br>';
                    }

                    echo '</td>';
                    break;
                case 'checkbox':
                    echo '<td>' . $field['label'] . '</td>';
                    echo '<td>';

                    for ($j = 0; $j < count($field['entry_ids']); $j++) {
                        echo '<input type="checkbox" name="' . $field['name'] . '" id="' . $field['entry_ids'][$j] . '" value="' . $field['entry_values'][$j] . '">';
                        echo '<label for="' . $field['entry_ids'][$j] . '">' . $field['entry_labels'][$j] . '</label><br>';
                    }

                    echo '</td>';
                    break;
                case 'select':
                    echo '<td><label for="' . $field['id'] . '">' . $field['label'] . '</label></td>';
                    echo '<td><select name="' . $field['name'] . '" id="' . $field['id'] . '"' . ($field['required'] ? ' required' : '') . '>';

                    for ($j = 0; $j < count($field['entry_values']); $j++) {
                        echo '<option value="' . $field['entry_values'][$j] . '">' . $field['entry_labels'][$j] . '</option>';
                    }

                    echo '</select></td>';
                    break;
                case 'textarea':
                    echo '<td><label for="' . $field['id'] . '">' . $field['label'] . '</label></td>';
                    echo '<td><textarea name="' . $field['name'] . '" id="' . $field['id'] . '"' . ($field['required'] ? ' required' : '') . '></textarea></td>';
                    break;
            }

            echo '</tr>';
        }

        echo '<tr><td><input type="submit" name="tombol" value="' . $this->submit . '"></td></tr>';
        echo '</table>';
        echo '</form>';
    }

    function add_text_field($id, $name, $label, $required = false) {
        $field = array();
        $field['type'] = 'text';
        $field['id'] = $id;
        $field['name'] = $name;
        $field['label'] = $label;
        $field['required'] = $required;
        array_push($this->fields, $field);
    }

    function add_password_field($id, $name, $label, $required = false) {
        $field = array();
        $field['type'] = 'password';
        $field['id'] = $id;
        $field['name'] = $name;
        $field['label'] = $label;
        $field['required'] = $required;
        array_push($this->fields, $field);
    }

    function add_radio_field($name, $label, $entry_ids, $entry_values, $entry_labels, $required = false) {
        $field = array();
        $field['type'] = 'radio';
        $field['name'] = $name;
        $field['label'] = $label;
        $field['entry_ids'] = $entry_ids;
        $field['entry_values'] = $entry_values;
        $field['entry_labels'] = $entry_labels;
        $field['required'] = $required;
        array_push($this->fields, $field);
    }

    function add_checkbox_field($name, $label, $entry_ids, $entry_values, $entry_labels) {
        $field = array();
        $field['type'] = 'checkbox';
        $field['name'] = $name;
        $field['label'] = $label;
        $field['entry_ids'] = $entry_ids;
        $field['entry_values'] = $entry_values;
        $field['entry_labels'] = $entry_labels;
        array_push($this->fields, $field);
    }

    function add_select_field($id, $name, $label, $entry_values, $entry_labels, $required = false) {
        $field = array();
        $field['type'] = 'select';
        $field['id'] = $id;
        $field['name'] = $name;
        $field['label'] = $label;
        $field['entry_values'] = $entry_values;
        $field['entry_labels'] = $entry_labels;
        $field['required'] = $required;
        array_push($this->fields, $field);
    }

    function add_textarea_field($id, $name, $label, $required = false) {
        $field = array();
        $field['type'] = 'textarea';
        $field['id'] = $id;
        $field['name'] = $name;
        $field['label'] = $label;
        $field['required'] = $required;
        array_push($this->fields, $field);
    }

    function get_data() {
        for ($i = 0; $i < count($this->fields); $i++) {
            $name = str_replace('[]', '', $this->fields[$i]['name']);
            $data[$name] = $_POST[$name];
        }

        return $data;
    }
}
