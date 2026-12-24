<?php
namespace Modules\Catalog\Database\Seeders;
use Illuminate\Database\Seeder;
use Modules\Catalog\Models\Category;
use Modules\Catalog\Models\CategoryModule;
class CategorySeeder extends Seeder {
 public function run(): void {
  $items=[
   ['Technology','technology','Web development, AI, software and digital skills.','⌘'],
   ['Business','business','Entrepreneurship, management, finance and strategy.','▦'],
   ['Design','design','Graphic design, UI/UX, branding and creative tools.','✳'],
   ['Languages','languages','English, Hindi, Gujarati and global communication.','文'],
   ['General Knowledge','general-knowledge','History, culture, civics and everyday knowledge.','◎'],
   ['Career & Jobs','career-jobs','Career planning, interviews and workplace skills.','↗'],
   ['Digital Marketing','digital-marketing','SEO, social media, advertising and analytics.','◉'],
   ['Daily Challenges','daily-challenges','Short activities to practise and learn every day.','✓'],
   ['Live Events','live-events','Webinars, workshops and interactive sessions.','◷'],
   ['Science','science','Physics, chemistry, biology, space and discovery.','⚛'],
   ['Personal Development','personal-development','Productivity, confidence and personal growth.','✦'],
   ['Entertainment','entertainment','Trivia, puzzles, games and brain teasers.','◇']
  ];
  $modules=[['courses','Courses'],['articles','Articles & guides'],['videos','Videos'],['quizzes','Quizzes & tests'],['projects','Practical projects'],['challenges','Challenges'],['community','Community']];
  foreach($items as $i=>[$name,$slug,$desc,$icon]){
   $cat=Category::withTrashed()->updateOrCreate(['slug'=>$slug],['name'=>$name,'short_description'=>$desc,'description'=>$desc,'icon'=>$icon,'sort_order'=>($i+1)*10,'is_active'=>true,'deleted_at'=>null]);
   foreach($modules as $j=>[$key,$label]) CategoryModule::firstOrCreate(['category_id'=>$cat->id,'module_key'=>$key],['label'=>$label,'is_enabled'=>true,'sort_order'=>($j+1)*10]);
  }
 }
}
