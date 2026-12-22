<?php

namespace App\Services;

use App\CustomServices\ImageService;
use App\Models\TeamDesignation;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class TeamService
{
    public function storeDesignation(array $data, bool $active): TeamDesignation
    {
        $designation = new TeamDesignation;
        $this->fillDesignation($designation, $data, $active);
        $designation->save();

        return $designation;
    }

    public function updateDesignation(TeamDesignation $designation, array $data, bool $active): TeamDesignation
    {
        $this->fillDesignation($designation, $data, $active);
        $designation->save();

        return $designation;
    }

    public function deleteDesignation(TeamDesignation $designation): void
    {
        TeamMember::where('designation_id', $designation->id)->update(['designation_id' => null]);
        $designation->delete();
    }

    protected function fillDesignation(TeamDesignation $designation, array $data, bool $active): void
    {
        $title = $data['title'];

        $designation->title = $title;
        $designation->slug = Str::slug($title, '-');
        $designation->sorting_order = $data['sorting_order'];
        $designation->status = $active;
    }

    public function storeMember(array $data, bool $active, ?UploadedFile $image = null): TeamMember
    {
        $member = new TeamMember;
        $this->fillMember($member, $data, $active);

        if ($image) {
            $member->image = ImageService::saveImage($image);
        }

        $member->save();

        return $member;
    }

    public function updateMember(TeamMember $member, array $data, bool $active, ?UploadedFile $image = null): TeamMember
    {
        $this->fillMember($member, $data, $active);

        if ($image) {
            $oldFileName = $member->image;
            $member->image = ImageService::saveImage($image);

            if (! empty($oldFileName) && $oldFileName !== $member->image) {
                ImageService::deleteImage($oldFileName);
            }
        }

        $member->save();

        return $member;
    }

    public function deleteMember(TeamMember $member): void
    {
        $image = $member->image;

        if (! empty($image)) {
            ImageService::deleteImage($image);
        }

        $member->delete();
    }

    public function deleteMemberImage(TeamMember $member): void
    {
        $oldFileName = $member->image;
        $member->image = null;
        $member->save();

        if (! empty($oldFileName)) {
            ImageService::deleteImage($oldFileName);
        }
    }

    protected function fillMember(TeamMember $member, array $data, bool $active): void
    {
        $member->name = $data['name'];
        $member->category_id = $data['team_category'];
        $member->designation_id = $data['designation'];
        $member->facebook = $data['facebook'] ?? null;
        $member->linkedin = $data['linkedin'] ?? null;
        $member->status = $active;
    }
}
