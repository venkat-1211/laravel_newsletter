<?php

namespace App\Http\Controllers;

use App\Models\Body;
use App\Models\Footer;
use App\Models\Header;
use App\Models\Layout;
use App\Models\Sidebar;
use App\Models\User;
use App\Repositories\Interfaces\BodyRepositoryInterface;
use App\Repositories\Interfaces\FileRepositoryInterface;
use App\Repositories\Interfaces\FooterRepositoryInterface;
use App\Repositories\Interfaces\HeaderRepositoryInterface;
use App\Repositories\Interfaces\LayoutRepositoryInterface;
use App\Repositories\Interfaces\SidebarRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class LayoutController extends Controller
{
    protected $userRepository;

    protected $layoutRepository;

    protected $fileRepository;

    protected $headerRepository;

    protected $bodyRepository;

    protected $footerRepository;

    protected $sidebarRepository;

    public function __construct(UserRepositoryInterface $userRepository, LayoutRepositoryInterface $layoutRepository, FileRepositoryInterface $fileRepository, HeaderRepositoryInterface $headerRepository, BodyRepositoryInterface $bodyRepository, FooterRepositoryInterface $footerRepository, SidebarRepositoryInterface $sidebarRepository)
    {
        $this->userRepository = $userRepository;
        $this->layoutRepository = $layoutRepository;
        $this->fileRepository = $fileRepository;
        $this->headerRepository = $headerRepository;
        $this->bodyRepository = $bodyRepository;
        $this->footerRepository = $footerRepository;
        $this->sidebarRepository = $sidebarRepository;
    }

    public function index()
    {
        // fetch superadmin user id
        $superAdminId = $this->userRepository->superAdminId();

        $layouts = $this->layoutRepository->superAdminLayouts($superAdminId);

        return view('pages.layout', compact('layouts'));
    }

    public function store(Request $request)
    {

        // Correct validation syntax
        $validator = Validator::make($request->all(), [
            'layout_name' => 'required|unique:layouts,name',  // Correct syntax
        ], [
            'layout_name.unique' => 'The layout name has already been taken.',
            'layout_name.required' => 'The layout name field is required.',
        ]);

        // Handle validation failure
        if ($validator->fails()) {
            // Get all error messages
            $errorMessages = $validator->errors()->all();

            // Ensure the pointer is at the first element
            reset($errorMessages);

            // Get the first error message
            $firstElement = current($errorMessages);

            // Store the first error in session
            Session::flash('error', $firstElement);

            // Redirect back with input
            return redirect()->back()->withInput();
        }

        // Create Layout

        $layout = $this->layoutRepository->store([
            'user_id' => auth()->user()->id,
            'name' => $request->layout_name,
        ]);

        // Handle Logo File Upload
        $logoFileName = $this->fileRepository->headerLogoUpload($request);

        // Header
        $this->headerRepository->store([
            'layout_id' => $layout->id,
            'text_position' => $request->header_text_position,
            'text_value' => $request->header_text_value,
            'logo_position' => $request->header_logo_position,
            'logo_name' => $logoFileName,
            'styles' => [
                'background-color' => $request->header_background_color,
            ],
        ]);

        // Sidebar
        $sidebar_content = $request->sidebar_content;
        $sidebar_content = implode('+++', $sidebar_content);
        $this->sidebarRepository->store([
            'layout_id' => $layout->id,
            'position' => $request->sidebar_position,
            'content' => $sidebar_content,
        ]);

        // Body
        $body_content = $request->body_content;
        $body_content = implode('+++', $body_content);
        $this->bodyRepository->store([
            'layout_id' => $layout->id,
            'position' => $request->body_position,
            'content' => $body_content,
        ]);

        // Footer

        $this->footerRepository->store([
            'layout_id' => $layout->id,
            'text' => $request->footer_text,
        ]);

        Session::flash('success', 'Layout added successfully!');

        return redirect()->route('layout.index');
    }

    public function preview($id)
    {
        $layout = $this->layoutRepository->findWithAllRelations($id);

        if (! $layout) {
            return '<p class="text-danger">Layout not found!</p>';
        }

        return view('layouts.preview-table', compact('layout'));
    }

    // LayoutController.php
    public function edit($id)
    {
        $layout = $this->layoutRepository->findWithAllRelations($id);

        if (! $layout) {
            return '<p class="text-danger">Layout not found!</p>';
        }

        return view('pages.edit-layout-form', compact('layout'));
    }

    public function update(Request $request, $id)
    {
        $layout = $this->layoutRepository->find($id);

        // Update Layout Name
        $layout->update([
            'name' => $request->layout_name,
        ]);

        // Handle Logo File Upload
        $logoFileName = $this->fileRepository->updateHeaderLogo($request, $layout->header->logo_name);

        // Update Header
        $layout->header->update([
            'text_position' => $request->header_text_position,
            'text_value' => $request->header_text_value,
            'logo_position' => $request->header_logo_position,
            'logo_name' => $logoFileName,
            'styles' => [
                'background-color' => $request->header_background_color,
            ],
        ]);

        // Update Sidebar
        if ($layout->sidebar) {
            $sidebar_content = implode('+++', $request->sidebar_content);
            $layout->sidebar->update([
                'position' => $request->sidebar_position,
                'content' => $sidebar_content,
            ]);
        } else {
            $this->sidebarRepository->store([
                'layout_id' => $layout->id,
                'position' => $request->sidebar_position,
                'content' => implode('+++', $request->sidebar_content),
            ]);
        }

        // Update Body
        if ($layout->body) {
            $body_content = implode('+++', $request->body_content);
            $layout->body->update([
                'position' => $request->body_position,
                'content' => $body_content,
            ]);
        } else {
            // Create new Body if missing
            $this->bodyRepository->store([
                'layout_id' => $layout->id,
                'position' => $request->body_position,
                'content' => implode('+++', $request->body_content),
            ]);
        }

        // Update Footer
        if ($layout->footer) {
            $layout->footer->update([
                'text' => $request->footer_text,
            ]);
        } else {
            // Create new Footer if missing
            $this->footerRepository->store([
                'layout_id' => $layout->id,
                'text' => $request->footer_text,
            ]);
        }

        Session::flash('success', 'Layout updated successfully!');

        return redirect()->route('layout.index');
    }

    public function destroy($id)
    {
        $layout = $this->layoutRepository->find($id);
        $layout->delete();

        Session::flash('success', 'Layout deleted successfully!');

        return redirect()->route('layout.index');
    }
}
