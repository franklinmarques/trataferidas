<?php

namespace App\Models;

use App\Services\Model;

class CvProfessionalExperienceModel extends Model
{
    protected static string $tableName = 'tbl_cv_professional_experiences';

    public int $id;
    public int $cv_user_id;
    public string $company_name;
    public string $office;
    public float $salary;
    public null|string $penult_office;
    public float|null $penult_salary;
    public null|string $antepenult_office;
    public float|null $antepenult_salary;
    public bool|null $hide_for_companies;
    public null|string $hierarchical_level;
    public null|string $area;
    public null|string $specialization;
    public string $country;
    public string $state;
    public string $city;
    public int $start_month;
    public int $start_year;
    public int|null $end_month;
    public int|null $end_year;
    public bool|null $actual_job;
    public null|string $description_of_activities;
    public null|string $description_of_activities_penult;
    public null|string $description_of_activities_antepenult;
    public bool|null $recommendation_to_a_friend;
    public bool|null $recommendation_to_the_board;
    public null|string $opinion_about_the_board;
    public null|string $opinion_about_the_company;
    public null|string $positive_points;
    public null|string $negative_points;
    public null|string $opinion_title;
    public int|null $benefit_assessment;
    public int|null $work_environment_assessment;
    public int|null $availability_assessment;
    public int|null $promotion_opportunity_assessment;
    public null|string $keywords;
    public null|string $keywords_penult;
    public null|string $keywords_antepenult;

    public function getCv()
    {

    }
}