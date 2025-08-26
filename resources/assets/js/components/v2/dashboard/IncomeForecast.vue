<template>
  <div class="col-lg-3">
    <div class="panel panel-default">
      <div class="panel-body">
        <div class="col-md-12">
          <div
            style="display:flex; align-items:center; justify-content:center;flex-direction:column;"
          >
            <h4 id="forecasted-income">{{ income }}</h4>
            <h4>FORECASTED INCOME FOR THIS MONTH</h4>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
export default {
  data() {
    return {
      income: 0
    };
  },
  props: {
    vendorId: {
      type: Number,
      required: true
    }
  },
  methods: {
    async getForecast() {
      try {
        const res = await axios.get(
          `/v2/dashboard/vendors/${this.vendorId}/monthly-forecasts`
        );
        this.income = `$${res.data.monthly_forecast}`;
      } catch (err) {
        console.error(err);
      }
    }
  },
  mounted() {
    this.getForecast();
  }
};
</script>
