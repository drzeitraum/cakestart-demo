<?php
declare(strict_types=1);

namespace App\Model\Table;

use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Table;
use Cake\ORM\RulesChecker;
use Cake\Validation\Validator;

class ProductsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('products');
        $this->setPrimaryKey('id');
        $this->setDisplayField('title');
        $this->addBehavior('Timestamp');
        $this->belongsTo('Sections', ['className' => 'CakeStart.Sections', 'foreignKey' => 'section_id']);
    }

    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        foreach (['sitemap_changefreq', 'sitemap_priority'] as $field) {
            if (($data[$field] ?? null) === '') {
                $data[$field] = null;
            }
        }
    }

    public function afterSave(EventInterface $event, EntityInterface $entity): void
    {
        $this->touchSections($entity);
    }

    public function afterDelete(EventInterface $event, EntityInterface $entity): void
    {
        $this->touchSections($entity);
    }

    private function touchSections(EntityInterface $entity): void
    {
        $sections = $this->getAssociation('Sections')->getTarget();
        $ids = array_unique([(int)$entity->get('section_id'), (int)$entity->getOriginal('section_id')]);
        foreach ($ids as $id) {
            $sections->touchContent($id);
        }
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['section_id'], 'Sections'));
        $rules->add($rules->isUnique(['slug'], __('This slug is already in use.')));

        return $rules;
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator->integer('section_id')->greaterThan('section_id', 0)->requirePresence('section_id', 'create')->notEmptyString('section_id');
        $validator->scalar('title')->maxLength('title', 255)->requirePresence('title', 'create')->notEmptyString('title');
        $validator->scalar('slug')->maxLength('slug', 255)->requirePresence('slug', 'create')->notEmptyString('slug')
            ->add('slug', 'format', ['rule' => ['custom', '/^[a-z0-9]+(?:-[a-z0-9]+)*$/D']])
            ->add('slug', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);
        $validator->decimal('price')->greaterThanOrEqual('price', 0)
            ->lessThanOrEqual('price', 9999999999.99)
            ->regex('price', '/^[0-9]+(?:\.[0-9]{1,2})?$/D', __('Use no more than two decimal places.'))
            ->notEmptyString('price');
        $validator->scalar('description')->allowEmptyString('description');
        $validator->scalar('image')->maxLength('image', 255)->allowEmptyString('image');
        $validator->scalar('meta_title')->maxLength('meta_title', 255)->allowEmptyString('meta_title');
        $validator->scalar('meta_description')->maxLength('meta_description', 510)->allowEmptyString('meta_description');
        $validator->integer('priority')->range('priority', [-2147483648, 2147483647])->notEmptyString('priority');
        $validator->allowEmptyString('sitemap_changefreq')
            ->inList('sitemap_changefreq', ['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'], __('Invalid change frequency.'));
        $validator->allowEmptyString('sitemap_priority')
            ->regex('sitemap_priority', '/^(?:0(?:\.[0-9])?|1(?:\.0)?)$/D', __('Use a priority from 0.0 to 1.0.'));
        $validator->boolean('is_enabled')->notEmptyString('is_enabled')
            ->boolean('is_indexable')->notEmptyString('is_indexable')
            ->boolean('is_in_sitemap')->notEmptyString('is_in_sitemap');
        return $validator;
    }
}
