<x-layouts.app title="Create Student">

    <h1>Add New Student</h1>

    <x-students.form
        :action="route('students.store')"
    />

</x-layouts.app>